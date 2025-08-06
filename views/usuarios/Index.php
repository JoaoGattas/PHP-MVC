<div class="container">
  <h1>Lista de Usuarios</h1>
</div>

<div class="container text-end">
  <div class="row">
    <div class="col-md-12">
      <a href="<?= BASE_URL; ?>Usuario/create" class="btn btn-success mb-3">Adicionar Usuario</a>
    </div>
  </div>
</div>
<div class="container">
  <h3 class="mb-4">Filtro de Dados</h3>
  <form method="GET" action="" class="row g-3">

    <!-- Campo de busca por nome -->
    <div class="col-md-6">
      <label for="nome" class="form-label">Nome</label>
      <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o Usuario">
    </div>

    <!-- Campo de ordenação -->
    <div class="col-md-4">
      <label for="order" class="form-label">Ordenar por</label>
      <select class="form-select" id="order" name="order">
        <option value="id">ID</option>
        <option value="nome">Login</option>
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
        <th scope="col">Login</th>
        <th scope="col">Password</th>
        <th scope="col">Ação</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $usuario) { ?>
        <tr>
          <th scope="row"><?= $usuario['id'] ?></th>
          <td><?= $usuario['login'] ?></td>
          <td><?= $usuario['password'] ?></td>
          <td>
            <a href="<?= BASE_URL; ?>Usuarios/show/<?= $curso['id'] ?>" class="btn btn-outline-success btn-sm">Ver</a>
            <a href="<?= BASE_URL; ?>Usuarios/edit/<?= $curso['id'] ?>" class="btn btn-outline-info btn-sm">Editar</a>
            <a href="<?= BASE_URL; ?>Usuarios/destroy/<?= $curso['id'] ?>" class="btn btn-outline-danger btn-sm">Deletar</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<div class="container">
  <nav aria-label="Page navigation example">
    <ul class="pagination">
      <?php for ($q = 1; $q <= $numberOfPages; $q++): ?>
        <?php if ($current_page == $q) : ?>
          <li class="page-item active"><a class="page-link" href="#"><?= $q ?></a></li>
          <?php else: ?>
      <li class="page-item"><a class="page-link" href="<?= BASE_URL; ?>usuario?p=<?= $q; ?>"><?= $q; ?></a></li>
      <?php endif; ?>
      <?php endfor; ?>
    </ul>
  </nav>
</div>