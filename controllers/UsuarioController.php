<?php

class UsuarioController extends Controller
{
    private $data;



    private function loadDefaultData($title = "", $menu_active = "")
    {

        $this->data['title'] = $title;
        $this->data['menu_active'] = $menu_active;
    }

    public function index()
    {
        $usuario = new Usuario(); // chama o model
        $filters = [];

        $limit = 1;
        $this->data['current_page'] = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $offset = ($this->data['current_page'] - 1) * $limit;           

        $result = $usuario->getAll($offset, $limit, $filters);

        $this->data['usuarios'] = $result['data'];
        $this->data['totalItens'] = $result['total']; // ou totalAlunos, se preferir
        $this->data['numberOfPages'] = ceil($this->data['totalItens'] / $limit);
      

        $this->loadTemplate("home", "usuarios/index", $this->data);
    }

    public function create()
    { //Chama o formulário de Cadastro


        $this->loadTemplate("home", "usuarios/adicionar", $this->data);
    }

    public function store()
    { //Processa o formulário de Cadastro
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $password = $_POST["password"];
            $login = $_POST["login"];

            $Usuarios = new Usuario(); //Chama o model
            $Usuarios->setLogin($login);
            $Usuarios->setPassword($password);
            if ($Usuarios->create() == true) {
                header("Location:" . BASE_URL . "Usuario");
                exit;
            } else {
                $_SESSION['error'] = "Usuario não cadastrado, tente novamente.";
                header("Location:" . BASE_URL . "Usuario/create");
                exit;
            }
        }
    }

    public function show($id)
    { //Mostra um Aluno Específico

        $this->loadTemplate("home", "usuarios/ver", $this->data);
    }

    public function edit($id)
    { //Chama o formulário para Editar um Aluno

        $this->loadTemplate("home", "usuarios/editar", $this->data);
    }

    public function update($id)
    { //Processa o formulário de Edição

    }

    public function destroy($id)
    { //Deleta um Aluno Específico

    }
}
