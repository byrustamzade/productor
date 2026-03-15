<?php

namespace Productor\Commandor;

use Illuminate\Database\ConnectionResolverInterface as Resolver;

class CommandRepository
{
    /**
     * The name of the command table.
     *
     * @var string
     */
    protected $table;

    /**
     * The connection resolver instance.
     *
     * @var \Illuminate\Database\ConnectionResolverInterface
     */
    protected $resolver;

    /**
     * Create a new database migration repository instance.
     *
     * @param  \Illuminate\Database\ConnectionResolverInterface  $resolver
     * @param  string  $table
     * @return void
     */
    public function __construct(Resolver $resolver)
    {
        $this->table = 'commands';
        $this->resolver = $resolver;
    }

    /**
     * Get the completed commands.
     *
     * @return array
     */
    public function getRan(){
        return $this->table()
            ->orderBy('batch', 'asc')
            ->orderBy('command', 'asc')
            ->pluck('command')->all();
    }

    /**
     * Get a query builder for the command table.
     *
     * @return \Illuminate\Database\Query\Builder
     */
    protected function table()
    {
        return $this->getConnection()->table($this->table)->useWritePdo();
    }

    /**
     * Resolve the database connection instance.
     *
     * @return \Illuminate\Database\Connection
     */
    public function getConnection()
    {
        return $this->resolver->connection();
    }

    /**
     * Get the next command batch number.
     *
     * @return int
     */
    public function getNextBatchNumber()
    {
        return $this->getLastBatchNumber() + 1;
    }

    /**
     * Get the last migration batch number.
     *
     * @return int
     */
    public function getLastBatchNumber()
    {
        return $this->table()->max('batch');
    }

    /**
     * Log that a command was run.
     *
     * @param  string  $file
     * @param  int  $batch
     * @return void
     */
    public function log($file, $batch)
    {
        $record = [
            'command'   => $file,
            'batch'     => $batch,
            'created_at'=> date('Y-m-d H:i:s'),
        ];

        $this->table()->insert($record);
    }
}
