<?php

namespace Productor\Commandor;

use Symfony\Component\Console\Output\OutputInterface;
use Illuminate\Database\DatabaseManager;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;


class Executor
{
    /**
     * The filesystem instance.
     *
     * @var \Illuminate\Filesystem\Filesystem
     */
    protected $files;

    /**
     * The output interface implementation.
     *
     * @var \Symfony\Component\Console\Output\OutputInterface
     */
    protected $output;

    /**
     * The command repository.
     *
     * @var \Productor\Commandor\CommandRepository
     */
    protected $repository;

    /**
     * The connection resolver instance.
     *
     * @var \Illuminate\Database\DatabaseManager
     */
    protected $resolver;

    /**
     * Create a new executor instance.
     *
     * @param  \Illuminate\Filesystem\Filesystem  $files
     * @return void
     */
    public function __construct(
        Filesystem $files,
        CommandRepository $repository,
        DatabaseManager $resolver
    )
    {
        $this->files        = $files;
        $this->repository   = $repository;
        $this->resolver     = $resolver;
    }

    /**
     * Set the output implementation that should be used by the console.
     *
     * @param  \Symfony\Component\Console\Output\OutputInterface  $output
     * @return $this
     */
    public function setOutput(OutputInterface $output)
    {
        $this->output = $output;

        return $this;
    }

    /**
     * Run the pending commands at a given path.
     *
     * @param  array|string  $paths
     * @param  array  $options
     * @return array
     */
    public function run($paths = [], array $options = [])
    {
        // Once we grab all of the migration files for the path, we will compare them
        // against the migrations that have already been run for this package then
        // run each of the outstanding migrations against a database connection.
        $files = $this->getCommandFiles($paths);

        $this->requireFiles($commands = $this->pendingCommands(
            $files, $this->repository->getRan()
        ));

        // Once we have all these migrations that are outstanding we are ready to run
        // we will go ahead and run them "up". This will execute each migration as
        // an operation against a database. Then we'll return this list of them.
        $this->runPending($commands, $options);

        return $commands;
    }

    /**
     * Get all of the migration files in a given path.
     *
     * @param  string|array  $paths
     * @return array
     */
    public function getCommandFiles($paths)
    {
        return Collection::make($paths)->flatMap(function ($path) {
            return Str::endsWith($path, '.php') ? [$path] : $this->files->glob($path.'/*_*.php');
        })->filter()->values()->keyBy(function ($file) {
            return $this->getCommandorName($file);
        })->sortBy(function ($file, $key) {
            return $key;
        })->all();
    }

    /**
     * Get the name of the commandor.
     *
     * @param  string  $path
     * @return string
     */
    public function getCommandorName($path)
    {
        return str_replace('.php', '', basename($path));
    }

    /**
     * Require in all the command files in a given path.
     *
     * @param  array  $files
     * @return void
     */
    public function requireFiles(array $files)
    {
        foreach ($files as $file) {
            $this->files->requireOnce($file);
        }
    }

    /**
     * Get the commad files that have not yet run.
     *
     * @param  array  $files
     * @param  array  $ran
     * @return array
     */
    protected function pendingCommands($files, $ran)
    {
        return Collection::make($files)
            ->reject(function ($file) use ($ran) {
                return in_array($this->getCommandName($file), $ran);
            })->values()->all();
    }

    /**
     * Get the name of the command.
     *
     * @param  string  $path
     * @return string
     */
    public function getCommandName($path)
    {
        return str_replace('.php', '', basename($path));
    }

    /**
     * Run an array of commands.
     *
     * @param  array  $commands
     * @param  array  $options
     * @return void
     */
    public function runPending(array $commands, array $options = [])
    {
        // First we will just make sure that there are any migrations to run. If there
        // aren't, we will just make a note of it to the developer so they're aware
        // that all of the migrations have been run against this database system.
        if (count($commands) === 0) {

            $this->note('<info>Nothing to execute.</info>');

            return;
        }

        // Next, we will get the next batch number for the migrations so we can insert
        // correct batch number in the database migrations repository when we store
        // each migration's execution. We will also extract a few of the options.
        $batch = $this->repository->getNextBatchNumber();

        // Once we have the array of migrations, we will spin through them and run the
        // migrations "up" so the changes are made to the databases. We'll then log
        // that the migration was run so we don't repeat it next time we execute.
        foreach ($commands as $file) {
            $this->runUp($file, $batch);
        }
    }

    /**
     * Run "up" a command instance.
     *
     * @param  string  $file
     * @param  int  $batch
     * @param  bool  $pretend
     * @return void
     */
    protected function runUp($file, $batch)
    {
        // First we will resolve a "real" instance of the migration class from this
        // migration file name. Once we have the instances we can run the actual
        // command such as "up" or "down", or we can just simulate the action.
        $command = $this->resolve(
            $name = $this->getCommandName($file)
        );

        $this->note("<comment>Executing:</comment> {$name}");

        $startTime = microtime(true);

        $this->runCommand($command, 'up');

        $runTime = number_format((microtime(true) - $startTime) * 1000, 2);

        // Once we have run a migrations class, we will log that it was run in this
        // repository so that we don't try to run it next time we do a migration
        // in the application. A migration repository keeps the migrate order.
        $this->repository->log($name, $batch);

        $this->note("<info>Executed:</info>  {$name} ({$runTime}ms)");
    }

    /**
     * Resolve a command instance from a file.
     *
     * @param  string  $file
     * @return object
     */
    public function resolve($file)
    {
        $class = Str::studly(implode('_', array_slice(explode('_', $file), 4)));

        return new $class;
    }

    /**
     * Write a note to the console's output.
     *
     * @param  string  $message
     * @return void
     */
    protected function note($message)
    {
        if ($this->output) {
            $this->output->writeln($message);
        }
    }

    /**
     * Run a command inside a transaction if the database supports it.
     *
     * @param  object  $command
     * @param  string  $method
     * @return void
     */
    protected function runCommand($command, $method)
    {
        $connection = $this->resolveConnection();

        $callback = function () use ($command, $method) {
            if (method_exists($command, $method)) {
                $command->{$method}();
            }
        };

        $this->getSchemaGrammar($connection)->supportsSchemaTransactions()
            ? $connection->transaction($callback)
            : $callback();
    }

    /**
     * Resolve the database connection instance.
     *
     * @param  string  $connection
     * @return \Illuminate\Database\Connection
     */
    public function resolveConnection()
    {
        return $this->resolver->connection();
    }

    /**
     * Get the schema grammar out of a migration connection.
     *
     * @param  \Illuminate\Database\Connection  $connection
     * @return \Illuminate\Database\Schema\Grammars\Grammar
     */
    protected function getSchemaGrammar($connection)
    {
        if (is_null($grammar = $connection->getSchemaGrammar())) {
            $connection->useDefaultSchemaGrammar();

            $grammar = $connection->getSchemaGrammar();
        }

        return $grammar;
    }
}
