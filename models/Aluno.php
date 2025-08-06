<?php

// Model: Responsável por lidar com a lógica de negócio e banco de dados relacionado ao aluno
class Aluno extends Model
{
    private $id;
    private $matricula;
    private $nome;
    private $data_nascimento;
    private $cidade;
    private $genero;
    private $escolaridade;
    private $frequencia;

    // Setters: permitem que os dados sejam atribuídos aos atributos privados da classe
    public function setId($id) { $this->id = $id; }
    public function setMatricula($matricula) { $this->matricula = $matricula; }
    public function setNome($nome) { $this->nome = $nome; }
    public function setDataNascimento($data_nascimento) { $this->data_nascimento = $data_nascimento;  }   
    public function setCidade($cidade) { $this->cidade = $cidade; }
    public function setGenero($genero) { $this->genero = $genero; }
    public function setEscolaridade($escolaridade) { $this->escolaridade = $escolaridade; }
    public function setFrequencia($frequencia) { $this->frequencia = $frequencia; }

    // Método para cadastrar um novo aluno no banco de dados
    public function create()
    {
        $sql = "INSERT INTO alunos (matricula, nome, data_nascimento, cidade, genero, escolaridade) VALUES (:matricula, :nome, :data_nascimento, :cidade, :genero, :escolaridade)";
        $sql = $this->db->prepare($sql);
        $sql->bindValue(":matricula", $this->matricula);
        $sql->bindValue(":nome", $this->nome);
        $sql->bindValue(":data_nascimento", $this->data_nascimento);
        $sql->bindValue(":cidade", $this->cidade);
        $sql->bindValue(":genero", $this->genero);
        $sql->bindValue(":escolaridade", $this->escolaridade);        
        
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
        if (!empty($filters['nome'])) $where[] = "nome LIKE :nome";
        if (!empty($filters['matricula'])) $where[] = "matricula = :matricula";
        if (!empty($filters['id'])) $where[] = "id = :id";
        if (!empty($filters['cidade'])) $where[] = "cidade = :cidade";
        if (!empty($filters['data_nascimento'])) $where[] = "data_nascimento <= :data_nascimento";
        if (!empty($filters['genero_exato'])) $where[] = "genero_exato = :genero_exato";
        if (!empty($filters['genero_diferente'])) $where[] = "genero_diferente != :genero_diferente";
        if (!empty($filters['escolaridade_exato'])) $where[] = "escolaridade_exato = :escolaridade_exato";
        if (!empty($filters['escolaridade_diferente'])) $where[] = "escolaridade_diferente != :escolaridade_diferente";
        if (!empty($filters['frequencia'])) $where[] = "frequencia >= 75";

        $order = !empty($filters['order']) ? $filters['order'] : "alunos.id";

        // OVER() permite contar o total de alunos mesmo com LIMIT aplicado
        $sql = "SELECT *, COUNT(*) OVER() AS total FROM alunos
                WHERE " . implode(' AND ', $where) . "
                ORDER BY {$order}
                LIMIT {$offset}, {$limit}";

        $sql = $this->db->prepare($sql);

        // Atribui os valores aos filtros, se existirem
        if (!empty($filters['nome'])) $sql->bindValue(":nome", "%" . $filters['nome'] . "%");
        if (!empty($filters['matricula'])) $sql->bindValue(":matricula", $filters['matricula']);
        if (!empty($filters['id'])) $sql->bindValue(":id", $filters['id']);
        if (!empty($filters['cidade'])) $sql->bindValue(":cidade", $filters['cidade']);
        if (!empty($filters['data_nascimento'])) $sql->bindValue(":data_nascimento", $filters['data_nascimento']);
        if (!empty($filters['genero_exato'])) $sql->bindValue(":genero_exato", $filters['genero_exato']);
        if (!empty($filters['genero_diferente'])) $sql->bindValue(":genero_diferente", $filters['genero_diferente']);
        if (!empty($filters['escolaridade_exato'])) $sql->bindValue(":escolaridade_exato", $filters['escolaridade_exato']);
        if (!empty($filters['escolaridade_diferente'])) $sql->bindValue(":escolaridade_diferente", $filters['escolaridade_diferente']);
        if (!empty($filters['frequencia'])) $sql->bindValue(":frequencia", $filters['frequencia']);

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
        $sql = "SELECT * FROM alunos WHERE id = :id";
        $sql = $this->db->prepare($sql);
        $sql->bindValue(":id", $this->id);
        $sql->execute();

        if ($sql->rowCount() > 0) {
            $data = $sql->fetch(PDO::FETCH_ASSOC);
        }

        return $data;
    }

    public function update(){
        $sql = "UPDATE alunos SET nome = :nome, matricula = :matricula, data_nascimento = :data_nascimento, cidade = :cidade, genero = :genero, escolaridade = :escolaridade, frequencia = :frequencia WHERE id = :id";
       

        $sql = $this->db->prepare($sql);
        $sql->bindValue(":id", $this->id);
        $sql->bindValue(":nome", $this->nome);
        $sql->bindValue(":matricula", $this->matricula);
        $sql->bindValue(":data_nascimento", $this->data_nascimento);
        $sql->bindValue(":cidade", $this->cidade);
        $sql->bindValue(":genero", $this->genero);
        $sql->bindValue(":escolaridade", $this->escolaridade);
        $sql->bindValue(":frequencia", $this->frequencia);
        $sql->execute();


        return $sql->rowCount() > 0;
    }

    public function delete(){
        $sql = "DELETE FROM alunos WHERE id = :id";
        $sql = $this->db->prepare($sql);
        $sql->bindValue(":id", $this->id);
        $sql->execute();

        return $sql->rowCount() > 0;
    }
}