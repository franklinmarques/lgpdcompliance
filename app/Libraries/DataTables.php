<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\BaseResult;
use CodeIgniter\Database\Query;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use stdClass;

/**
 * Created by PhpStorm.
 * User: frank
 * Date: 09/01/2019
 * Time: 01:51
 */
class DataTables
{
    /**
     * List of chosen select columns.
     *
     * @var array
     * @access private
     */
    private array $select = [];

    /**
     * Alias name for main table.
     *
     * @var string
     * @access private
     */
    private string $alias = 't';

    /**
     * Subquery which the query is targeting.
     *
     * @var string
     * @access private
     */
    private string $subquery = '';

    /**
     * List of searchable columns.
     *
     * @var array
     * @access private
     */
    private array $search = [];

    /**
     * List of orderable columns.
     *
     * @var array
     * @access private
     */
    private array $order = [];

    /**
     * Limit and offset of query result.
     *
     * @var array
     * @access private
     */
    private array $limit = [];

    /**
     * Offset of query result.
     *
     * @var integer
     * @access private
     */
    private int $offset = 0;

    /**
     * Query result returned.
     *
     * @var array
     * @access private
     */
    private array $queryResult = [];

    /**
     * Query filtered result returned.
     *
     * @var array
     * @access private
     */
    private array $queryFilteredResult = [];

    /**
     * Number of total fields returned.
     *
     * @var integer
     * @access private
     */
    private int $recordsTotal = 0;

    /**
     * Number of filtered fields returned.
     *
     * @var integer
     * @access private
     */
    private int $recordsFiltered = 0;

    /**
     * Incoming/server side HTTP Request
     *
     * @var IncomingRequest|CLIRequest
     * @access private
     */
    private IncomingRequest|CLIRequest $request;

    /**
     * Database connection
     *
     * @var BaseConnection
     * @access private
     */
    private BaseConnection $db;

    /**
     * CI Singleton
     *
     * @var object
     * @access private
     */
    private $_CI;

    // -------------------------------------------------------------------------

    /**
     * Constructor.
     *
     * @param array $config
     * @return void
     */
    public function __construct(array $config = [])
    {
        if (count($config) > 0) {
            $this->setOptions($config);
        }
        $this->request = request();
        $this->db = db_connect();
        log_message('debug', "DataTables Class Initialized");
    }

    // -------------------------------------------------------------------------

    /**
     * Run parameterized methods.
     *
     * @param array $config
     * @param bool $reset
     * @return void
     */
    public function setOptions(array $config = [], bool $reset = true): void
    {
        if ($reset) {
            $this->reset();
        }
        foreach ($config as $attribute => $value) {
            $method = 'set' . ucfirst($attribute);
            if (method_exists($this, $method) and $method !== 'setOptions') {
                $this->$method($value);
            }
        }
    }

    /**
     * Reset instance attributes
     *
     * @return void
     */
    public function reset(): void
    {
        $this->select = [];
        $this->alias = 't';
        $this->subquery = '';
        $this->search = [];
        $this->order = [];
        $this->recordsTotal = 0;
        $this->recordsFiltered = 0;
    }

    /**
     * Set list of selectors, searches and orders columns.
     *
     * @param array $columns
     * @param bool $reset
     * @return void
     */
    public function setColumns(array $columns, bool $reset = false): void
    {
        $this->setSelect($columns, $reset);
        $this->setSearch($columns, $reset);
        $this->setOrder($columns, $reset);
    }

    /**
     * Set list of chosen select columns.
     *
     * @param array $select
     * @param bool $reset
     * @return void
     */
    public function setSelect(array $select, bool $reset = false): void
    {
        $this->setClause('select', $select, $reset);
    }

    /**
     * Set alias name for main table.
     *
     * @param string $alias
     * @return void
     */
    public function setAlias(string $alias = 't'): void
    {
        if (strlen($this->subquery) == 0) {
            $this->alias = strlen($alias) > 0 ? ($alias . '.') : 't';
        }
    }

    /**
     * Set sub-query into from clause.
     *
     * @param string $query
     * @return void
     */
    public function setSubquery(string $query = ''): void
    {
        $this->subquery = strlen($query) > 0 ? $query : $this->db->getLastQuery();
    }

    /**
     * Set list of searchable columns.
     *
     * @param array $search
     * @param bool $reset
     * @return void
     */
    public function setSearch(array $search, bool $reset = false): void
    {
        $this->setClause('search', $search, $reset);
    }

    /**
     * Set list of orderable columns.
     *
     * @param array $order
     * @param bool $reset
     * @return void
     */
    public function setOrder(array $order, bool $reset = false): void
    {
        foreach ($order as $key => $value) {
            if (is_int($key)) {
                $order[$value] = $value;
                unset($order[$key]);
            }
        }
        $this->setClause('order', $order, $reset);
    }

    /**
     * Set limit and offset values.
     *
     * @param array $limit
     * @param bool $reset
     * @return void
     */
    public function setLimit(array $limit, bool $reset = false): void
    {
        $this->setClause('limit', $limit, $reset);
    }

    /**
     * Set offset value.
     *
     * @param int $offset
     * @param bool $reset
     * @return void
     */
    public function setOffset(int $offset, bool $reset = false): void
    {
        $this->setClause('offset', $offset, $reset);
    }

    /**
     * Set the number of total fields returned.
     *
     * @return void
     */
    public function setRecordsTotal(): void
    {
        $this->recordsTotal = $this->db->result_id->num_rows ?? 0;
    }

    /**
     * Set the parameterized attributes.
     *
     * @param string $clause
     * @param string|int|array $values
     * @param bool $reset
     * @return void
     */
    private function setClause(string $clause, array|string|int $values, bool $reset = false): void
    {
        if ($reset) {
            $this->$clause = [];
        }
        if (is_int($values)) {
            $this->$clause = $values;
        } else {
            if (is_string($values)) {
                $values = explode(',', trim($values));
            }
            $this->$clause = array_merge($this->$clause, $values);
        }
    }

    /**
     * Generate the output object from query string.
     *
     * @param string $query
     * @param bool $reset
     * @return object
     */
    public function query(string $query, bool $reset = true)
    {
        $dbResult = $this->db->query($query);
        return $this->generate($dbResult, $reset);
    }

    public function getResult()
    {
        return $this->queryResult;
    }

    public function getFilteredResult()
    {
        return $this->queryFilteredResult;
    }

    // -------------------------------------------------------------------------

    /**
     * Generate the output object from query result object.
     *
     * @param bool|BaseResult|Query $query
     * @param bool $reset
     * @return object
     */
    public function generate(bool|BaseResult|Query $query, bool $reset = true)
    {
        // Prepare subquery
        $subquery = $this->subquery;
        if (empty($subquery)) {
            $subquery = $this->db->getLastQuery();
        }

        // Prepare list of fields
        $fields = $query->getFieldNames();

        // If list fields has cleared, set the query result again
        if (empty($fields)) {
            $query = $this->db->query("SELECT {$this->alias}* FROM ({$subquery}) {$this->alias}");
            $fields = $query->getFieldNames();
        }

        // Set number of total fields returned
        $this->queryResult = $query->getResultObject();
        $this->recordsTotal = $query->getNumRows();

        // Prepare select fields
        $select = array_intersect($this->select, $fields);
        if (empty($select)) {
            $select = [$this->alias . '.*'];
        } else {
            $fields = array_merge($select, $fields); // Rearrange list fields with priority order to select list
            $select = array_map(function ($field) {
                return $this->alias . '.' . $field;
            }, $select);
        }

        // use values from $_POST or $_GET
        $input = $this->request->getPost();
        if (empty($input)) {
            $input = $this->request->getGet();
        }
        if (empty($input)) {
            $input = [];
        }

        // prepare search conditions
        $search = [];
        if (!empty($input['search']['value'])) {
            $searchColumns = [];

            $searchable = array_column($input['columns'] ?? [], 'searchable');
            foreach ($fields as $key => $field) {
                if (!empty($searchable[$key])) {
                    $searchColumns[] = $field;
                }
            }

            if ($this->search) {
                $searchColumns = array_unique($this->search + $searchColumns);
            }

            foreach ($searchColumns as $field) {
                $search[] = $this->alias . '.' . $field . " LIKE '%" . trim(addslashes($input['search']['value'])) . "%'";
            }
        }

        // prepare order parameters
        $orderBy = [];
        if (!empty($input['order'])) {
            $orderColumns = array_map(function ($column) {
                return array_key_exists($column, $this->order) ? $this->order[$column] : $column;
            }, $fields);

            foreach ($input['order'] as $order) {
                if (isset($order['column']) and !empty($orderColumns[$order['column']])) {
                    $orderBy[] = $this->alias . '.' . $orderColumns[$order['column']] . ' ' . strtoupper($order['dir']);
                }
            }
        }

        // building main query
        $sql = 'SELECT ' . implode(', ', $select) .
            ' FROM (' . $subquery . ') ' . $this->alias;
        if ($search) {
            $sql .= ' WHERE ' . implode(' OR ', $search);
            // Set number of filtered fields returned
            $queryFiltered = $this->db->query($sql);
            $this->queryFilteredResult = $queryFiltered->getResultObject();
            $this->recordsFiltered = $queryFiltered->getNumRows();
        } else {
            $this->queryFilteredResult = $this->queryResult;
            $this->recordsFiltered = $this->recordsTotal;
        }
        if ($orderBy) {
            $sql .= ' ORDER BY ' . implode(', ', $orderBy);
        }
        if (count($this->limit) == 2) {
            $sql .= ' LIMIT ' . $this->limit[0] . ', ' . $this->limit[1];
        } elseif ($this->offset > 0) {
            $sql .= ' LIMIT ' . $this->offset . ', ' . $input['length'];
        } elseif (isset($input['length']) and $input['length'] > 0) {
            $sql .= ' LIMIT ' . $input['start'] . ', ' . $input['length'];
        }


        // run main query and return data result
        $data = $this->db->query($sql)->getResultObject();

        // create the output object
        $output = new stdClass();

        // set the output parameters
        $output->draw = isset($input['draw']) ? intval($input['draw']) : 0;
        $output->recordsTotal = $this->recordsTotal;
        $output->recordsFiltered = $this->recordsFiltered;
        $output->data = $data;


        // reset all class attributes if requested
        if ($reset) {
            $this->reset();
        }

        // return output
        return $output;
    }
}
