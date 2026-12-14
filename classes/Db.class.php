<?php

class Db
{
    private $_numRow = 0;
    private $dbh = null;

    public function __construct()
    {
        $path = getenv('BOOKSTORE_DB') ?: dirname(__DIR__) . '/bookstore.sqlite3';
        $this->dbh = new PDO('sqlite:' . $path);
        $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->dbh->sqliteCreateFunction('rand', static function () {
            return mt_rand() / mt_getrandmax();
        }, 0);
    }

    public function __destruct()
    {
        $this->dbh = null;
    }

    public function getRowCount()
    {
        return $this->_numRow;
    }

    private function query($sql, $arr = array(), $mode = PDO::FETCH_ASSOC)
    {
        $stm = $this->dbh->prepare($sql);
        $stm->execute($arr);

        if ($stm->columnCount() === 0) {
            $this->_numRow = $stm->rowCount();
            return array();
        }

        $rows = $stm->fetchAll($mode);
        $this->_numRow = count($rows);
        return $rows;
    }

    public function select($sql, $arr = array(), $mode = PDO::FETCH_ASSOC)
    {
        return $this->query($sql, $arr, $mode);
    }

    public function insert($sql, $arr = array(), $mode = PDO::FETCH_ASSOC)
    {
        $this->query($sql, $arr, $mode);
        return $this->getRowCount();
    }

    public function update($sql, $arr = array(), $mode = PDO::FETCH_ASSOC)
    {
        $this->query($sql, $arr, $mode);
        return $this->getRowCount();
    }

    public function delete($sql, $arr = array(), $mode = PDO::FETCH_ASSOC)
    {
        $this->query($sql, $arr, $mode);
        return $this->getRowCount();
    }
}