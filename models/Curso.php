<?php

class Curso extends Model
{
        private $id;
        private $nome;
        private $descricao;





        public function setId($id)
        {
                $this->id = $id;
        }
        public function setNome($nome)
        {
                $this->nome = $nome;
        }
        public function setDescricao($descricao)
        {
                $this->descricao = $descricao;
        }

        public function create()
        {

                $sql = "INSERT INTO cursos (nome, descricao) VALUES (:nome, :descricao)";
                $sql = $this->db->prepare($sql);
                $sql->bindValue(":nome", $this->nome);
                $sql->bindValue(":descricao", $this->descricao);
                return $sql->execute();

                if ($sql->rowCount() > 0) {
                        return true;
                } else {
                        return false;
                }
        }
        public function getAll($offset, $limit, $filters)
        {
                $data = ['data' => [], 'total' => 0];
                $where = ["1=1"];

                // Montando os filtros dinamicamente
                if (!empty($filters['nome'])) $where[] = "nome LIKE :nome";
                if (!empty($filters['descricao'])) $where[] = "descricao = :descricao";
                if (!empty($filters['id'])) $where[] = "id = :id";


                $order = !empty($filters['order']) ? $filters['order'] : "cursos.id";

                // OVER() permite contar o total de alunos mesmo com LIMIT aplicado
                $sql = "SELECT *, COUNT(*) OVER() AS total FROM cursos
                WHERE " . implode(' AND ', $where) . "
                ORDER BY {$order}
                LIMIT {$offset}, {$limit}";

                $sql = $this->db->prepare($sql);

                // Atribui os valores aos filtros, se existirem
                if (!empty($filters['nome'])) $sql->bindValue(":nome", "%" . $filters['nome'] . "%");
                if (!empty($filters['descricao'])) $sql->bindValue(":descricao", $filters['descricao']);
                if (!empty($filters['id'])) $sql->bindValue(":id", $filters['id']);
                $sql->execute();
                $rows = $sql->fetchAll(PDO::FETCH_ASSOC);

                if (count($rows) > 0) {
                        $data['data'] = $rows;
                        $data['total'] = $rows[0]['total'] ?? 0;
                }

                return $data;
        }

        public function get()
        {

                $data = [];

                $sql = "SELECT * FROM cursos WHERE id = :id";
                $sql = $this->db->prepare($sql);
                $sql->bindValue(":id", $this->id);
                $sql->execute();

                if ($sql->rowCount() > 0) {
                        $data = $sql->fetch(PDO::FETCH_ASSOC);
                }

                return $data;
        }
        public function delete()
        {
                $sql = "DELETE FROM cursos WHERE id = :id";
                $sql = $this->db->prepare($sql);
                $sql->bindValue(":id", $this->id);
                $sql->execute();

                return $sql->rowCount() > 0;
        }
}
