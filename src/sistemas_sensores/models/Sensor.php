<?php
/**
 * SISTEMA: Sistema de Gerenciamento de Sensores
 * ARQUIVO: Sensor.php
 * DESCRIÇÃO: Model para operações CRUD da tabela sensores
 * AUTOR: Junior Developer
 * VERSÃO: 1.0
 */

class Sensor {
    
    /**
     * @var PDO $db Conexão com o banco de dados
     * @access private
     */
    private $db;
    
    /**
     * Construtor da classe Sensor
     * Inicializa a conexão com o banco de dados
     */
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    // =============================================
    // MÉTODOS CRUD - CREATE, READ, UPDATE, DELETE
    // =============================================
    
    /**
     * CREATE - Cadastra um novo sensor
     * 
     * @param array $data Dados do sensor a ser cadastrado
     * @return bool True em caso de sucesso, False em caso de erro
     */
    public function criar($data) {
        try {
            $sql = "INSERT INTO sensores 
                    (nome_sensor, tipo_sensor, localizacao, status, data_instalacao, ultima_calibracao, valor_limite, unidade_medida) 
                    VALUES (:nome_sensor, :tipo_sensor, :localizacao, :status, :data_instalacao, :ultima_calibracao, :valor_limite, :unidade_medida)";
            
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':nome_sensor' => $data['nome_sensor'],
                ':tipo_sensor' => $data['tipo_sensor'],
                ':localizacao' => $data['localizacao'],
                ':status' => $data['status'],
                ':data_instalacao' => $data['data_instalacao'],
                ':ultima_calibracao' => $data['ultima_calibracao'],
                ':valor_limite' => $data['valor_limite'],
                ':unidade_medida' => $data['unidade_medida']
            ]);
            
        } catch (PDOException $e) {
            error_log("Erro ao criar sensor: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * READ - Busca todos os sensores
     * 
     * @return array Lista de todos os sensores
     */
    public function listarTodos() {
        try {
            $sql = "SELECT * FROM sensores ORDER BY data_criacao DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erro ao listar sensores: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * READ - Busca sensor por ID
     * 
     * @param int $id ID do sensor
     * @return array|false Dados do sensor ou False se não encontrado
     */
    public function buscarPorId($id) {
        try {
            $sql = "SELECT * FROM sensores WHERE id_sensor = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Erro ao buscar sensor ID {$id}: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * UPDATE - Atualiza dados de um sensor
     * 
     * @param int $id ID do sensor a ser atualizado
     * @param array $data Novos dados do sensor
     * @return bool True em caso de sucesso, False em caso de erro
     */
    public function atualizar($id, $data) {
        try {
            $sql = "UPDATE sensores 
                    SET nome_sensor = :nome_sensor, 
                        tipo_sensor = :tipo_sensor, 
                        localizacao = :localizacao, 
                        status = :status, 
                        data_instalacao = :data_instalacao, 
                        ultima_calibracao = :ultima_calibracao, 
                        valor_limite = :valor_limite, 
                        unidade_medida = :unidade_medida 
                    WHERE id_sensor = :id";
            
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':nome_sensor' => $data['nome_sensor'],
                ':tipo_sensor' => $data['tipo_sensor'],
                ':localizacao' => $data['localizacao'],
                ':status' => $data['status'],
                ':data_instalacao' => $data['data_instalacao'],
                ':ultima_calibracao' => $data['ultima_calibracao'],
                ':valor_limite' => $data['valor_limite'],
                ':unidade_medida' => $data['unidade_medida'],
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Erro ao atualizar sensor ID {$id}: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * DELETE - Remove um sensor
     * 
     * @param int $id ID do sensor a ser removido
     * @return bool True em caso de sucesso, False em caso de erro
     */
    public function excluir($id) {
        try {
            $sql = "DELETE FROM sensores WHERE id_sensor = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Erro ao excluir sensor ID {$id}: " . $e->getMessage());
            return false;
        }
    }
    
    // =============================================
    // MÉTODOS ADICIONAIS
    // =============================================
    
    /**
     * Busca sensores por status
     * 
     * @param string $status Status dos sensores (ativo, inativo, manutencao)
     * @return array Lista de sensores com o status especificado
     */
    public function buscarPorStatus($status) {
        try {
            $sql = "SELECT * FROM sensores WHERE status = :status ORDER BY nome_sensor";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erro ao buscar sensores por status {$status}: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Busca sensores por tipo
     * 
     * @param string $tipo Tipo dos sensores
     * @return array Lista de sensores do tipo especificado
     */
    public function buscarPorTipo($tipo) {
        try {
            $sql = "SELECT * FROM sensores WHERE tipo_sensor = :tipo ORDER BY nome_sensor";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erro ao buscar sensores por tipo {$tipo}: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Conta total de sensores por status
     * 
     * @return array Contagem de sensores agrupados por status
     */
    public function contarPorStatus() {
        try {
            $sql = "SELECT status, COUNT(*) as total FROM sensores GROUP BY status";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erro ao contar sensores por status: " . $e->getMessage());
            return [];
        }
    }
}
?>