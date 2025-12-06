<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
 <h2>Agendamento de Horário</h2>   
 <form action="salvar.php" method="post">
<label for="nome">Nome:</label>
<input type="text" name="nome" required>
<label for="telefone">telefone:</label>
<input type="text" name="telefone" required>
<label for="servico">Serviço</label>
<select name="servico">
    <option value="">Selecione</option>
    <option >Corte de Cabelo</option>
    <option >Escova</option>
    <option >Manicure</option>
    <option >Pedicure</option>
    <option >Maquiagem</option>
    </select>
    <label for="data">Data</label>
    <input type="date" name="data" required>

    <label for="Hora">Hora</label>
    <input type="time" name="Hora">
    <button type="submit">Agendar</button>

 </form>
 <a class="botao-lista" href="listar.php">Ver Agendamento</a>
</div>  
</body>
</html>