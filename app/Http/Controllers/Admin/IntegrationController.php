<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Integration\FirstStepStoreRequest;
use App\QueryFilters\Admin\Integration\ValidatedFilter;
use App\QueryFilters\Admin\Integration\IsActiveFilter;
use App\QueryFilters\Admin\Integration\CompanyFilter;
use App\Http\Requests\Admin\Integration\EditRequest;
use App\Traits\Integration\DownloadFilesTrait;
use App\Jobs\Product\IntegrateProductsJob;
use App\Traits\Integration\ProcessTrait;
use Illuminate\Support\Facades\Storage;
use App\Jobs\Integration\ReApproveJob;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Pipeline\Pipeline;
use App\Models\IntegrationField;
use App\Models\IntegrationLog;
use Illuminate\Http\Request;
use App\Models\Integration;
use App\Models\Company;
use App\Models\Brand;
use Inertia\Inertia;

class IntegrationController extends Controller
{
    use ProcessTrait, DownloadFilesTrait;

    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $query = Integration::query();

        $integrations = app(Pipeline::class)->send($query)
            ->through([
                CompanyFilter::class,
                IsActiveFilter::class,
                ValidatedFilter::class
            ])->thenReturn()
            ->with('company')
            ->paginate($validated['per_page'] ?? 50);

        $integrations->setPath('');
        $integrations->appends($request->all());

        $companies = Company::where('is_active', 1)->select('id as value', 'description as label')->get();

        return Inertia::render('admin/Integration/Browse', [
            'integrations' => $integrations,
            'companies' => $companies
        ]);
    }

    public function create()
    {
        $companies = Company::where('is_active', 1)->where('api_integration', 0)->get();
        $types = ['xml' => 'XML', 'api' => 'API'];
        $loginTypes = ['basic' => 'Basic', 'token' => 'Token'];
        $updateTime = Integration::UPDATE_TIME;

        return Inertia::render('admin/Integration/Add/FirstStep', [
            'companies' => $companies,
            'types' => $types,
            'login_types' => $loginTypes,
            'update_times' => $updateTime
        ]);
    }

    /**
     * @throws \JsonException
     */
    public function store(FirstStepStoreRequest $request)
    {
        $validated = $request->validated();

        $fields = IntegrationField::where('is_active', 1)
            ->orderBy('order')
            ->get();
        $parameters = [];
        foreach ($fields as $field) {
            $parameters[$field->key] = null;
        }

        $options = $validated['options'] ?? json_encode([]);

        $integration = Integration::create([
            'company_id' => $validated['company'],
            'links' => json_encode($validated['urls'], JSON_THROW_ON_ERROR),
            'settings' => json_encode($parameters, JSON_THROW_ON_ERROR),
            'image_base_url' => $validated['image_base_url'] ?? null,
            'type' => $validated['type'] ?? null,
            'username' => $validated['username'] ?? null,
            'password' => base64_encode($validated['password'] ?? null),
            'token' => $validated['token'] ?? null,
            'login_type' => $validated['login_type'] ?? null,
            'options' => $options,
            'is_active' => $validated['is_active'] ?? false,
            'stock_update_time' => $validated['stock_update_time']
        ]);

        $integration->createLog("Created integration.");

        return redirect()->route('integrations.download-files.view', $integration)->with([
            'success' => 'Parameters updated successfully'
        ]);
    }

    public function parametersView(Integration $integration)
    {
        $integration = $integration->load('company');

        if (empty($integration->files)) {
            return redirect()->route('integrations.edit', $integration);
        }

        if ($integration->type === 'xml') {
            $content = $this->xmlToArray($integration->files[0]);
            $content = $this->getArrayData($content);
            $content = is_array($content) ? array_slice($content, 0, 1000) : [];
        } else {
            $content = $this->jsonToArray($integration->files[0]);
        }

        $fields = IntegrationField::where('is_active', 1)
            ->orderBy('order')
            ->get();

        $availableKeys = arrayKeysRecursive($content);

        return Inertia::render('admin/Integration/Add/ThirdStep', [
            'integration' => $integration,
            'content' => $content,
            'fields' => $fields,
            'available_keys' => $availableKeys
        ]);
    }

    public function storeParameters(Request $request, Integration $integration)
    {
        $validated = $request->validate([
            'parameters' => 'required|array'
        ]);

        $oldParameters = $integration->settings;

        $parameters = json_encode($validated['parameters'], JSON_THROW_ON_ERROR);
        $integration->settings = $parameters;
        $integration->validated = 0;
        $integration->save();

        $message = "Updated parameters. <br> <b>From</b>: <i>" . $oldParameters . "</i>. <br> <b>To</b>: <i>" . $parameters . "</i>";
        $integration->createLog($message);

        return redirect()->route('integrations.show', $integration)->with(['success' => "Stored successfully"]);
    }

    public function downloadFilesView(Integration $integration)
    {
        return Inertia::render('admin/Integration/Add/SecondStep', [
            'integration' => $integration
        ]);
    }

    public function downloadFiles(Request $request, Integration $integration)
    {
        $validated = $request->validate([
            'url' => 'required|url'
        ]);

        $integration->load('company');

        $url = $validated['url'];

        if ($integration->type === 'xml') {
            $file = $this->downloadXmlFiles($url, $integration);

            $files = $integration->files;
            $files[] = $file;
            $files = array_unique($files);

            $integration->documents = array_values($files);
            $integration->is_active = 1;
            $integration->save();
        } else if ($integration->type === 'api') {
            $file = $this->downloadApiFiles($url, $integration, true);

            $files = $integration->files;
            $files[] = $file;

            $documents = [];

            foreach ($files as $file) {
                if (is_string($file)) {
                    $documents[] = $file;
                } else if (is_array($file)) {
                    foreach ($file as $item) {
                        $documents[] = $item;
                    }
                }
            }

            $documents = array_unique($documents);
            $integration->documents = $documents;
            $integration->is_active = 1;
            $integration->save();
        }

        $response = [
            'success' => "Files downloaded successfully."
        ];
        return response()->json($response);
    }

    public function show(Integration $integration)
    {
        $integration = $integration->load('company');

        $content = collect();
        $products = collect();

        try {
            if ($integration->files && $integration->files[0]) {
                if ($integration->type === 'xml') {
                    $content = $this->xmlToArray($integration->files[0]);
                    $productData = $this->getArrayData($content);
                    $productData = array_slice($productData, 0, 100);
                    $products = $this->getData($integration, $productData);
                    $content = $products->take(50);
                } else {
                    $content = $this->jsonToArray($integration->files[0]);
                    $products = $this->getData($integration, $content);
                    $content = $products->take(50);
                }
            }
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Store products job error:', ['error' => $message]);
            return redirect()->route('integrations.parameters.edit', $integration)->with(['error' => $e->getMessage()]);
        }

        $errorValues = [];
        $features = getFeatures();
        foreach ($products as $product) {
            $values = array_map('gettype', $product->toArray());
            unset($values['images']);

            foreach ($features as $feature) {
                $featureVal = $product->pluck($feature->key)->toArray();
                foreach ($featureVal as $value) {
                    if (is_array($value)) {
                        $name = is_array($product['name']) ? json_encode($product['name'], JSON_THROW_ON_ERROR) : $product['name'];
                        $barcode = is_array($product['barcode']) ? json_encode($product['barcode'], JSON_THROW_ON_ERROR) : $product['barcode'];
                        $errorValues[] = $feature->name . ' error. ' . $name . ' | Barcode: ' . $barcode;
                    }
                }
            }

            if (in_array('array', $values, true)) {
                $name = is_array($product['name']) ? json_encode($product['name'], JSON_THROW_ON_ERROR) : $product['name'];
                $barcode = is_array($product['barcode']) ? json_encode($product['barcode'], JSON_THROW_ON_ERROR) : $product['barcode'];
                $key = $name . ' | Barcode: ' . $barcode;
                if (!in_array($key, $errorValues, true)) {
                    $errorValues[] = $key;
                }
            }

        }

        $fields = IntegrationField::where('is_active', 1)
            ->orderBy('order')
            ->get();

        return Inertia::render('admin/Integration/Show', [
            'integration' => $integration,
            'content' => $content,
            'fields' => $fields,
            'error_values' => $errorValues
        ]);
    }

    public function edit(Integration $integration)
    {
        $companies = Company::where('is_active', 1)->where('api_integration', 0)->get();
        $types = ['xml' => 'XML', 'api' => 'API'];
        $loginTypes = ['basic' => 'Basic', 'token' => 'Token'];
        $updateTime = Integration::UPDATE_TIME;

        return Inertia::render('admin/Integration/Edit', [
            'integration' => $integration,
            'companies' => $companies,
            'types' => $types,
            'login_types' => $loginTypes,
            'update_times' => $updateTime
        ]);
    }

    public function update(EditRequest $request, Integration $integration)
    {
        $validated = $request->validated();

        $oldValues = $integration->toArray();

        $integration->company_id = $validated['company'];
        $integration->links = json_encode($validated['urls']);
        $integration->image_base_url = $validated['image_base_url'] ?? null;
        $integration->type = $validated['type'] ?? null;
        $integration->username = $validated['username'] ?? null;
        $integration->token = $validated['token'] ?? null;
        $integration->login_type = $validated['login_type'] ?? null;
        $integration->is_active = $validated['is_active'] ?? false;
        $integration->stock_update_time = $validated['stock_update_time'] ?? false;
        $options = $validated['options'] ?? json_encode([]);
        $integration->options = $options;
        $integration->documents = json_encode([]);

        if (array_key_exists('password', $validated) && !empty($validated['password'])) {
            $integration->password = base64_encode($validated['password']);
        }

        $integration->save();

        $message = "Updated integration. <br> <b>From</b>: <i>" . json_encode($oldValues, JSON_THROW_ON_ERROR) . "</i>. <br> <b>To</b>: <i>"
            . json_encode($integration->toArray(), JSON_THROW_ON_ERROR) . "</i>";
        $integration->createLog($message);

        return Inertia::render('admin/Integration/Add/SecondStep', [
            'integration' => $integration
        ]);
    }

    public function integrationValidationView(Integration $integration)
    {
        $data = null;
        $parameters = [];

        foreach ($integration->files as $key => $file) {
            $path = Storage::disk('public')->path($file);
            if ($key === 0 && !empty($file) && file_exists($path)) {
                if ($integration->type === 'xml') {
                    $data = $this->xmlToArray($file);
                    $data = $this->getArrayData($data);
                    $data = $this->getData($integration, $data);
                    $features = getFeatures();
                    $parameters['gender'] = array_values(array_unique($data->pluck('gender')->toArray()));
                    $parameters['category'] = array_values(array_unique($data->pluck('categories')->toArray()));

                    $response = [];
                    if (array_key_exists('family_code_index', $integration->parameters)) {
                        $familyCodeIndex = explode('-', $integration->parameters['family_code_index']);
                        if (count($familyCodeIndex) > 0) {
                            $startIndex = array_key_exists(0, $familyCodeIndex) ? (int)$familyCodeIndex[0] : null;
                            $endIndex = array_key_exists(1, $familyCodeIndex) ? (int)$familyCodeIndex[1] : null;
                            foreach ($data as $item) {
                                $code = substr($item['code'], $startIndex ?? 0, $endIndex ?? strlen($item['code']));
                                $response[$code][] = $item;
                            }
                        } else {
                            $response = $data->groupBy('code')->take(30);
                        }
                    } else {
                        $response = $data->groupBy('code')->take(30);
                    }

                } else {
                    $data = $this->jsonToArray($file);
                    $data = $this->getData($integration, $data);
                    $features = getFeatures();
                    foreach ($features as $feature) {
                        $parameters[$feature->key] = array_values(array_unique($data->pluck($feature->key)->toArray()));
                    }
                    $parameters['gender'] = array_values(array_unique($data->pluck('gender')->toArray()));
                    $parameters['category'] = array_values(array_unique($data->pluck('categories')->toArray()));

                    $response = $data->groupBy('code')->take(30);
                }
            }
        }
        $options = IntegrationField::where('is_active', true)->where('type', 'option')->get();

        return Inertia::render('admin/Integration/Validation', [
            'integration' => $integration,
            'products' => $response,
            'options' => $options,
            'parameters' => $parameters
        ]);
    }

    public function integrationValidate(Integration $integration)
    {

        $brands = Brand::where('company_id', $integration->company_id)->count();

        if ($brands === 0) {
            $message = "Please create at least one brand";
            $message = str_pad($message, random_int(32, 35), '.', STR_PAD_RIGHT);
            return redirect()->back()
                ->with(['error' => $message]);
        }

        $integration->validated = 1;
        $integration->save();

        $integration->createLog("Validated integration.");

        return redirect()->route('integrations.show', $integration)
            ->with(['success' => "Validated successfully"]);
    }

    public function integrate(Request $request, Integration $integration)
    {
        $validated = $request->validate([
            'type' => 'sometimes'
        ]);
        if ($integration->validated) {
            $type = $validated['type'] ?? null;
            if ($type === 'stock_update') {
                $type = 'stock_quantity';
            } else {
                $type = 'default';
            }

            IntegrateProductsJob::dispatch($integration, $type);

            $integration->createLog("Clicked manual update. Type:" . $type);

            return redirect()->route('integrations.index', $integration)
                ->with(['success' => "Integration will be updated"]);
        }

        return redirect()->route('integrations.index', $integration)
            ->with(['error' => "Integration not validated yet"]);
    }

    public function showHistory(Request $request, Integration $integration)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        $history = IntegrationLog::where('integration_id', $integration->id)
            ->with('user')
            ->orderByDesc('id')
            ->paginate($validated['per_page'] ?? 25);

        $history->setPath('');
        $history->appends($request->all());

        return Inertia::render('admin/Integration/History', [
            'integration' => $integration,
            'history' => $history
        ]);
    }

    public function approveIntegration(Integration $integration)
    {
        ReApproveJob::dispatch($integration);
        return redirect()->route('integrations.show', $integration)->with(['success' => "Approve process started"]);
    }
}
