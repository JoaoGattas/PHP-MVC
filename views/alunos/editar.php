<div class="container">
        <h1>Edição do Aluno - #<?= $aluno['id']; ?> <?= $aluno['nome']; ?></h1>
    </div>
    <form action="<?= BASE_URL;?>Aluno/update/<?= $aluno['id']; ?>" method="POST">

        <div class="container">
            <label for="nome" class="form-label">Insira seu nome:</label>
            <input type="text" name="nome" class="form-control" value="<?= $aluno['nome']; ?>">
        </div>
        <div class="container">
            <label for="matricula" class="form-label">Insira sua matricula:</label>
            <input type="text" name="matricula" class="form-control" value="<?= $aluno['matricula']; ?>">
        </div>
        <div class="container">
            <label for="data_nascimento" class="form-label">Insira sua data de nascimento:</label>
            <input type="date" name="data_nascimento" class="form-control" value="<?= date('Y-m-d', strtotime($aluno['data_nascimento'])); ?>">
        </div>
        <div class="container">
            <label for="cidade" class="form-label">Insira sua cidade:</label>
            <input type="text" name="cidade" class="form-control" value="<?= $aluno['cidade']; ?>">
        </div>
        <div class="container">
            <label for="genero" class="form-label">Selecione seu gênero:</label>
            <select name="genero" id="genero">
                <option value="Masculino" <?= ($aluno['genero'] == "Masculino") ? "selected" : ""; ?>>Masculino</option>
                <option value="Feminino" <?= ($aluno['genero'] == "Feminino") ? "selected" : ""; ?>>Feminino</option>
                <option value="Outro" <?= ($aluno['genero'] == "Outro") ? "selected" : ""; ?>>Outro</option>
            </select>
        </div>
        <div class="container">
            <label for="escolaridade" class="form-label">Selecione sua escolaridade:</label>
            <select name="escolaridade" id="escolaridade">
                <option value="fundamental" <?= ($aluno['escolaridade'] == "fundamental") ? "selected" : ""; ?>>Ensino Fundamental</option>
                <option value="medio" <?= ($aluno['escolaridade'] == "medio") ? "selected" : ""; ?>>Ensino Médio</option>
                <option value="superior" <?= ($aluno['escolaridade'] == "superior") ? "selected" : ""; ?>>Superior</option>
            </select>
        </div>
        <div class="container">
            <label for="frequencia" class="form-label">Insira a frequência:</label>
            <input type="text" name="frequencia" class="form-control" value="<?= $aluno['frequencia']; ?>">
        </div>
        <div class="container">
            <button type="submit" >Atualizar</button>
        </div>
    </form>