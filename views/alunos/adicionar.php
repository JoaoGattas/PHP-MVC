<form action="<?= BASE_URL;?>Aluno/store" method="POST">
        

<div class="container">
    <h4>Adicionar Alunos</h4>
</div>

<div class="container">
            <label for="nome" class="form-label">insira seu nome:</label>
            <input type="text" name="nome" class="form-control">
        </div>
        <div class="container">
            <label for="matricula" class="form-label">insira sua matricula:</label>
            <input type="text" name="matricula" class="form-control">
        </div>
        <div class="container">
            <label for="data_nascimento" class="form-label">insira sua data de nascimento:</label>
            <input type="date" name="data_nascimento" class="form-control">
        </div>
        <div class="container">
            <label for="cidade" class="form-label">insira sua cidade:</label>
            <input type="text" name="cidade" class="form-control">
        </div>
        <div class="container">
            <label for="genero" class="form-label">selecione seu genero:</label>
            <select name="genero" id="genero">
                <option value="Masculino">Masculino</option>
                <option value="Feminino">Feminino</option>
                <option value="Outro">Outro</option>
            </select>
        </div>
        <div class="container">
            <label for="escolaridade" class="form-label">selecione sua escolaridade:</label>
            <select name="escolaridade" id="escolaridade">
                <option value="Ensino Fundamental">Ensino Fundamental</option>
                <option value="Ensino Médio">Ensino Médio</option>
                <option value="Ensino Superior">Ensino Superior</option>
                <option value="Pós-Graduação">Pós-Graduação</option>
            </select>
        </div>
        <div class="container">
            <button class="btn btn-success" type="submit" >cadastrar</button>
        </div>
    </form>