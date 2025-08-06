<div class="container">
  <h1>Lista de Cursos</h1>
</div>

<div class="container text-end">
  <div class="row">
    <div class="col-md-12">
      <a href="<?= BASE_URL; ?>Curso/create" class="btn btn-success mb-3">Adicionar Curso</a>
    </div>
  </div>
</div>
<div class="container">
  <h3 class="mb-4">Filtro de Dados</h3>
  <form method="GET" action="" class="row g-3">

    <!-- Campo de busca por nome -->
    <div class="col-md-6">
      <label for="nome" class="form-label">Nome</label>
      <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o Curso">
    </div>

    <!-- Campo de ordenação -->
    <div class="col-md-4">
      <label for="order" class="form-label">Ordenar por</label>
      <select class="form-select" id="order" name="order">
        <option value="id">ID</option>
        <option value="nome">Nome</option>
      </select>
    </div>

    <!-- Botão de enviar -->
    <div class="col-md-2 d-flex align-items-end">
      <button type="submit" class="btn btn-primary w-100">Filtrar</button>
    </div>

  </form>
</div>
<div class="container">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Descrição</th>
        <th scope="col">Ação</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cursos as $curso): ?>
        <tr>
          <th scope="row"><?= $curso['id'] ?></th>
          <td><?= $curso['nome'] ?></td>
          <td><?= $curso['descricao'] ?></td>
          <td>
            <a href="<?= BASE_URL; ?>Curso/show/<?= $curso['id'] ?>" class="btn btn-outline-success btn-sm">Ver</a>
            <a href="<?= BASE_URL; ?>Curso/edit/<?= $curso['id'] ?>" class="btn btn-outline-info btn-sm">Editar</a>
            <a href="<?= BASE_URL; ?>Curso/destroy/<?= $curso['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja deletar este Curso?');">
              Deletar
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="container">
  <nav aria-label="Page navigation example">
    <ul class="pagination">
      <?php for ($q = 1; $q <= $numberOfPages; $q++) : ?>
        <?php if ($current_page == $q) : ?>
          <li class="page-item active"><a class="page-link" href="#"><?= $q; ?></a></li>
        <?php else : ?>
          <li class="page-item "><a class="page-link" href="<?= BASE_URL; ?>Curso?p=<?= $q; ?><?= !empty($gets_active) ? '&' . $gets_active : ''; ?>"><?= $q; ?></a></li>
        <?php endif; ?>
      <?php endfor; ?>
    </ul>
  </nav>
</div>