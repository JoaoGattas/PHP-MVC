<?php

class CursoController extends Controller
{
    private $data;

    public function __construct()
    {
        parent::__construct();
        $this->data= [];
    }

    private function loadDefaultData($title = "", $menu_active = "")
    {

        $this->data['title'] = $title;
        $this->data['menu_active'] = $menu_active;
    }

    public function index()
    {
        $Curso = new Curso(); // chama o model
        $filters = [];

        $limit = 5;
        $this->data['current_page'] = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $offset = ($this->data['current_page'] - 1) * $limit;

        if (isset($_GET['nome'])) {
            $filters['nome'] = $_GET['nome'];
        }

        if (isset($_GET['order'])) {
            $filters['order'] = $_GET['order'];
        }


        $result = $Curso->getAll($offset, $limit, $filters);

        $this->data['cursos'] = $result['data'];
        $this->data['totalItens'] = $result['total']; // ou totalAlunos, se preferir
        $this->data['numberOfPages'] = ceil($this->data['totalItens'] / $limit);

        if (isset($_GET) && !empty($_GET)) {
            unset($_GET['p']);
            unset($_GET['q']);
            $this->data['gets_active'] = http_build_query($_GET);
        }




        $this->loadTemplate("home", "cursos/index", $this->data);
    }
    public function create()
    { 


        $this->loadTemplate("home", "cursos/adicionar", $this->data);
    }

    public function store()
    { //Processa o formulário de Cadastro
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = $_POST["nome"];
            $descricao = $_POST["descricao"];

            $Curso = new Curso(); //Chama o model
            $Curso->setDescricao($descricao);
            $Curso->setNome($nome);
            if ($Curso->create() == true) {
                header("Location:" . BASE_URL . "Curso");
                exit;
            } else {
                $_SESSION['error'] = "Curso não cadastrado, tente novamente.";
                header("Location:" . BASE_URL . "Curso/create");
                exit;
            }
        }
    }

    public function show()
    { //Mostra um Aluno Específico



        $this->loadTemplate("home", "cursos/ver", $this->data);
    }

    public function edit($id)
    { //Chama o formulário para Editar um Aluno

        $this->loadTemplate("home", "cursos/editar", $this->data);
    }

    public function update($id)
    { //Processa o formulário de Edição

    }

    public function destroy($id)
    { //Deleta um Curso Específico
        $Curso = new Curso(); //Chama o model
        $Curso->setId($id);
        if ($Curso->delete() == true) {
            header("Location:" . BASE_URL . "Curso");
            exit;
        } else {
            $_SESSION['error'] = "Curso não deletado, tente novamente.";
            header("Location:" . BASE_URL . "Curso");
            exit;
        }
    }
}
