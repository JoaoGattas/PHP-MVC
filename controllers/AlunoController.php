<?php

class AlunoController extends Controller
{
    private $data;

    public function __construct()
    {
        parent::__construct();

        $this->data = [];
    }

    private function loadDefaultData($title = "", $menu_active = "")
    {

        $this->data['title'] = $title;
        $this->data['menu_active'] = $menu_active;
    }

    public function index()
    {
        $Aluno = new Aluno(); // chama o model
        $filters = [];

        $limit = 15;
        $this->data['current_page'] = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $offset = ($this->data['current_page'] - 1) * $limit;

        if (isset($_GET['nome'])) {
            $filters['nome'] = $_GET['nome'];
        }

        if (isset($_GET['order'])) {
            $filters['order'] = $_GET['order'];
        }

        $result = $Aluno->getAll($offset, $limit, $filters);

        $this->data['alunos'] = $result['data'];
        $this->data['totalItens'] = $result['total']; // ou totalAlunos, se preferir
        $this->data['numberOfPages'] = ceil($this->data['totalItens'] / $limit);

        if (isset($_GET) && !empty($_GET)) {
            unset($_GET['p']);
            unset($_GET['q']);
            $this->data['gets_active'] = http_build_query($_GET);
        }

        $this->loadTemplate("home", "alunos/index", $this->data);
    }

    public function create()
    { //Chama o formulário de Cadastro


        $this->loadTemplate("home", "alunos/adicionar", $this->data);
    }

    public function store()
    { //processa a view (o form)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = $_POST["nome"];
            $matricula = $_POST["matricula"];
            $data_nascimento = $_POST["data_nascimento"];
            $cidade = $_POST["cidade"];
            $genero = $_POST["genero"];
            $escolaridade = $_POST["escolaridade"];

            $Aluno = new Aluno(); //Chama o model
            $Aluno->setNome($nome);
            $Aluno->setMatricula($matricula);
            $Aluno->setDataNascimento($data_nascimento);
            $Aluno->setCidade($cidade);
            $Aluno->setGenero($genero);
            $Aluno->setEscolaridade($escolaridade);
            if ($Aluno->create() == true) {
                header("Location:" . BASE_URL . "Aluno");
                exit;
            } else {
                $_SESSION['error'] = "Aluno não cadastrado, tente novamente.";
                header("Location:" . BASE_URL . "Aluno/create");
                exit;
            }
        }
    }

    public function show($id)
    { //Mostra um Aluno Específico

        $this->loadTemplate("home", "alunos/ver", $this->data);
    }

    public function edit($id)
    { //Chama o formulário para Editar um Aluno

        $Aluno = new Aluno();

        $Aluno->setId($id);

        $this->data['aluno'] = $Aluno->get();//pega os valores antigos para colocar no value do formulário

        $this->loadTemplate("home", "alunos/editar", $this->data);
    }

    public function update($id)
    { //Processa o formulário de Edição
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $nome = $_POST["nome"];
            $matricula = $_POST["matricula"];
            $data_nascimento = $_POST["data_nascimento"];
            $cidade = $_POST["cidade"];
            $genero = $_POST["genero"];
            $escolaridade = $_POST["escolaridade"];
            $frequencia = $_POST["frequencia"];

            $Aluno = new Aluno(); //Chama o model
            $Aluno->setId($id);
            $Aluno->setNome($nome);
            $Aluno->setMatricula($matricula);
            $Aluno->setDataNascimento($data_nascimento);
            $Aluno->setCidade($cidade);
            $Aluno->setGenero($genero);
            $Aluno->setEscolaridade($escolaridade);
            $Aluno->setFrequencia($frequencia);
            if ($Aluno->update() == true) {
                header("Location:" . BASE_URL . "Aluno");
                exit;
            } else {
                $_SESSION['error'] = "Aluno não atualizado, tente novamente.";
                header("Location:" . BASE_URL . "Aluno/edit/" . $id);
                exit;
            }
        }
    }

    public function destroy($id)
    { //Deleta um Aluno Específico
        $Aluno = new Aluno();

        $Aluno->setId($id);

        if ($Aluno->delete() == true) {
            header("location: " . BASE_URL . "Aluno");
            exit;    
        } else {
            $_SESSION["error"] = "Aluno não excluído";
            header("location: " . BASE_URL . "Aluno");
            exit;
        }
    }
}   