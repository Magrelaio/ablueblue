<?php


class DBConnection
{
	private $host = DB_SERVER;
	private $username = DB_USERNAME;
	private $password = DB_PASSWORD;
	private $database = DB_NAME;
	public $conn = null;

	public function __construct()
	{
		if (!isset($this->conn)) {
			$this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
			$this->conn->set_charset('utf8mb4');

			if ($this->conn->connect_error) {
				echo 'Cannot connect to database server: ' . $this->conn->connect_error;
				exit();
			}
		}
	}

	public function __destruct()
	{
		if ($this->conn && $this->conn->ping()) {  // Verifica se a conexão ainda está ativa
			$this->conn->close();
		}
	}
}

if (!defined('DB_SERVER')) {
	require_once '../initialize.php';
}

?>
