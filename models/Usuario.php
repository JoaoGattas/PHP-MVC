<?php

// Model: Responsável por lidar com a lógica de negócio e banco de dados relacionado ao aluno
class Usuario extends Model
{
    private $id;
    private $login;
    private $password;

    // Setters: permitem que os dados sejam atribuídos aos atributos privados da classe
    public function setId($id) { $this->id = $id; }
    public function setLogin($login) { $this->login = $login; }
    public function setPassword($password) { $this->password = $password; }

    // Método para cadastrar um novo aluno no banco de dados
    public function create()
    {
        $sql = "INSERT INTO usuarios (login, password) VALUES (:login, :password)";
        $sql = $this->db->prepare($sql);
        $sql->bindValue(":login", $this->login);
        $sql->bindValue(":password", $this->password);
        $sql->execute();

        // Retorna true se a inserção for bem-sucedida (afetou alguma linha)
        return $sql->rowCount() > 0;
    }

    // Método para buscar todos os alunos com filtros e paginação
    public function getAll($offset, $limit, $filters)
    {
        $data = ['data' => [], 'total' => 0];
        $where = ["1=1"];

        // Montando os filtros dinamicamente
        if (!empty($filters['login'])) $where[] = "login LIKE :login";
        if (!empty($filters['id'])) $where[] = "id = :id";
   

        $order = !empty($filters['order']) ? $filters['order'] : "usuarios.id";

        // OVER() permite contar o total de alunos mesmo com LIMIT aplicado
        $sql = "SELECT *, COUNT(*) OVER() AS total FROM usuarios
                WHERE " . implode(' AND ', $where) . "
                ORDER BY {$order}
                LIMIT {$offset}, {$limit}";

        $sql = $this->db->prepare($sql);

        // Atribui os valores aos filtros, se existirem
        if (!empty($filters['nome'])) $sql->bindValue(":nome", "%" . $filters['nome'] . "%");
        if (!empty($filters['id'])) $sql->bindValue(":id", $filters['id']);

        $sql->execute();
        $rows = $sql->fetchAll(PDO::FETCH_ASSOC);

        if (count($rows) > 0) {
            $data['data'] = $rows;
            $data['total'] = $rows[0]['total'] ?? 0;
        }

        return $data;
    }

    // Método para buscar um aluno específico pelo ID
    public function get()
    {
        $data = [];
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $sql = $this->db->prepare($sql);
        $sql->bindValue(":id", $this->id);
        $sql->execute();

        if ($sql->rowCount() > 0) {
            $data = $sql->fetch(PDO::FETCH_ASSOC);
        }

        return $data;
    }
}
