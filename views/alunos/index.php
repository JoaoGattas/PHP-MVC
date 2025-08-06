<div class="container">
  <h1>Lista de alunos</h1>
</div>

<div class="container text-end">
  <div class="row">
    <div class="col-md-12">
      <a href="<?= BASE_URL; ?>Aluno/create" class="btn btn-success mb-3">Adicionar Aluno</a>
    </div>
  </div>
</div>

<div class="container">
  <form method="GET" action="" class="row g-3">

    <!-- Campo de busca por nome -->
    <div class="col-md-6">
      <label for="nome" class="form-label">Nome</label>
      <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o nome" value="<?= isset($_GET['nome']) ? htmlspecialchars($_GET['nome']) : ''; ?>">
    </div>

    <!-- Campo de ordenação -->
    <div class="col-md-4">
      <label for="order" class="form-label">Ordenar por</label>
      <select class="form-select" id="order" name="order">
        <option value="id" <?= (isset($_GET['order']) && $_GET['order'] == 'id') ? 'selected' : ''; ?>>ID</option>
        <option value="nome" <?= (isset($_GET['order']) && $_GET['order'] == 'nome') ? 'selected' : ''; ?>>Nome</option>
      </select>
    </div>

    <!-- Botões -->
    <div class="col-md-2 d-flex align-items-end gap-2">
      <button type="submit" class="btn btn-primary w-100">Filtrar</button>

      <?php if (!empty($gets_active)) : ?>
        <a href="<?= BASE_URL; ?>Aluno" class="btn btn-secondary w-100">Limpar</a>
      <?php endif; ?>
    </div>

  </form>
</div>


<div class="container">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Matricula</th>
        <th scope="col">Data Nascimento</th>
        <th scope="col">Cidade</th>
        <th scope="col">Gênero</th>
        <th scope="col">Escolaridade</th>
        <th scope="col">Frêquencia</th>
        <th scope="col">Ação</th>
      </tr>
    </thead>
      <?php if (count($alunos) > 0) : ?>
        <?php foreach($alunos as $aluno) : ?>
        <tr>
          <th scope="row"><?= $aluno['id']; ?></th>
          <td><?= $aluno['nome']; ?></td>
          <td><?= $aluno['matricula']; ?></td>
          <td><?= $aluno['data_nascimento']; ?></td>
          <td><?= $aluno['cidade']; ?></td>
          <td><?= $aluno['genero']; ?></td>
          <td><?= $aluno['escolaridade']; ?></td>
          <td><?= $aluno['frequencia']; ?>%</td>
        
          <td>
            <a href="<?= BASE_URL; ?>Aluno/show/<?= $aluno['id']; ?>" class="btn btn-info btn-sm">Ver</a>
            <a href="<?= BASE_URL; ?>Aluno/edit/<?= $aluno['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="<?= BASE_URL; ?>Aluno/destroy/<?= $aluno['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja deletar este aluno?');">
              Deletar
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <td colspan="4" class="text-center">Nenhum aluno encontrado</td>
      <?php endif; ?>
    </>
  </table>
</div>

<div class="container">
  <nav aria-label="Page navigation example">
    <ul class="pagination">
      <?php for ($q = 1; $q <= $numberOfPages; $q++) : ?>
        <?php if ($current_page == $q) : ?>
          <li class="page-item active"><a class="page-link" href="#"><?= $q; ?></a></li>
        <?php else : ?>
          <li class="page-item "><a class="page-link" href="<?= BASE_URL; ?>Aluno?p=<?= $q; ?><?= !empty($gets_active) ? '&' . $gets_active : ''; ?>"><?= $q; ?></a></li>
        <?php endif; ?>
      <?php endfor; ?>
    </ul>
  </nav>
</div>