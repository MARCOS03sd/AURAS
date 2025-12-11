<?php
class Database {

    /** Recurso de Conexion */
    private $link;

    /** Parametros */
    private $host;
    private $usuario;
    private $clave;
    private $nombre;
    private $port;

    /** Mensaje de error */
    private $mensajeError = NULL;

    /** Constructor */
    public function __construct($host, $usuario, $clave, $nombre, $port = '5432') {
        $this->host = $host;
        $this->usuario = $usuario;
        $this->clave = $clave;
        $this->nombre = $nombre;
        $this->port = $port;
    }
    
    /**
     * Se encarga de realizar la conexion a PostgreSQL
     * Retorna TRUE si la conexion es exitosa, FALSE en caso contrario 
     */
    public function conectar() {
        $conn_string = "host={$this->host} port={$this->port} dbname={$this->nombre} user={$this->usuario} password={$this->clave}";
        $this->link = @pg_connect($conn_string);

        if (!$this->link) {
            $this->__setMensajeError("No se pudo conectar al motor PostgreSQL");
            return FALSE;
        }

        return TRUE;
    }

    /**
     * Se encarga de realizar la consulta en PostgreSQL
     * Retorna TRUE si la consulta es exitosa, 
     * Retorna ARRAY si la consulta arroja algun resultado
     * Retorna FALSE en caso contrario 
     */
    public function consulta($query) {
        if (!$this->link) {
            $this->conectar();
        }
        
        $resultado = @pg_query($this->link, $query);
        
        if ($resultado) {
            $numRows = pg_num_rows($resultado);
            if ($numRows > 0) {
                return $this->__obtenerResultados($resultado);
            } else {
                return TRUE;
            }
        }

        $this->__setMensajeError("No se pudo obtener el resultado: " . pg_last_error($this->link));
        return FALSE;
    }

    /**
     * Se encarga de retornar el arreglo completo de resultados obtenidos
     */
    private function __obtenerResultados($resultado) {
        $resultados = array();

        while ($fila = pg_fetch_assoc($resultado)) {
            $resultados[] = $fila;
        }

        pg_free_result($resultado);
        return $resultados;
    }

    /**
     * Retorna el ultimo identificador insertado en la base de datos
     */
    public function getLastID() {
        $result = pg_query($this->link, "SELECT lastval()");
        if ($result) {
            $row = pg_fetch_row($result);
            return $row[0];
        }
        return null;
    }

    /**
     * Realiza el escapado de la cadena usando el motor
     */
    public function escape($cadena) {
        if (!$this->link) {
            $this->conectar();
        }
        return pg_escape_string($this->link, $cadena);
    }

    /**
     * Se encarga de realizar la desconexion de PostgreSQL
     * Retorna TRUE si la desconexion es exitosa, FALSE en caso contrario 
     */
    public function desconectar() {
        if ($this->link) {
            if (pg_close($this->link)) {
                return TRUE;
            } else {
                echo "Error al cerrar la conexión";
                return FALSE;
            }
        }
        return FALSE;
    }
    

    /**
     * Guarda el mensaje de error
     */
    private function __setMensajeError($mensajeError) {
        $this->mensajeError = $mensajeError;
    }

    /**
     * Retorna el mensaje de error obtenido en la ultima operacion realizada en la base de datos
     */
    public function obtenerMensajeError() {
        return $this->mensajeError;
    }

    /** Destructor */
    public function Close() {
        $this->desconectar();
    }

}
