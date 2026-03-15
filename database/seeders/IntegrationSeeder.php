<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;
use App\Models\Integration;
use App\Models\Company;

class IntegrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     * @throws \JsonException
     */
    public function run()
    {
        $companies = Company::all();

        $urls = [
            'alberto_guardiano' => 'http://cdn1.xmlbankasi.com/p1/hoftqkuwzrwi/image/data/xml/ornek.xml',
            'curly' => 'https://www.curly.com.tr/TicimaxXml/DB777E11B9E94D12BA65A845F1F25B8E/',
            'online_taki' => 'https://www.onlinetaki.com/xml/buyer?username=Brndfni175&password=AxxQwBv4jSJxUeDiM8K7',
            'carmen' => 'http://www.carmen.com.tr/XMLExport/486DA8D231694049AAC8D8B534AF5919',
            'butik_buruc' => 'https://www.butikburuc.com/XMLExport/F69A0BB5F5E4439BADAB639287F49A67',
            'lescon' => 'https://www.lescon.com.tr/brendfoni.xml',
            'shaiqa' => 'http://shahiqa.xmlbankasi.com/image/data/xml/brendfoni.xml',
            'trendyol' => 'https://api.trendyol.com/b2bbuyergatewayapi/v1_1/offers'
        ];

        foreach ($companies as $company) {
            $files = [
                $company->name . '.xml'
            ];

            $settings = $this->getSettings($company->name);

            $content = [
                'company_id' => $company->id,
                'documents' => json_encode($files, JSON_THROW_ON_ERROR),
                'links' => json_encode([$urls[$company->name]], JSON_THROW_ON_ERROR),
                'settings' => json_encode($settings),
                'is_active' => 1,
                'type' => 'xml'
            ];

            if ($company->name === 'trendyol') {
                $content['type'] = 'api';
                $content['username'] = '23E72F00-DFA0-4006-B120-02DB15FAAD03';
                $content['password'] = 'FASMAyXyUG3mi';
                $content['login_type'] = 'basic';
                $content['options'] = json_encode($this->getSettings('trendyol_options'));
            }

            Integration::updateOrCreate($content);
        }
    }

    /**
     * @throws \JsonException
     */
    private function getSettings($name)
    {
        $file = Storage::disk('public')->path('json/productor_settings.json');
        $integrationSettings = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
        return $integrationSettings[$name];
    }
}
