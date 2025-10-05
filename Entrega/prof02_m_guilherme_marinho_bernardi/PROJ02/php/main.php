<main>
    <div id="conteiner">
        <p> Novo Cliente </p>


        <form action="index.php" method="post" id="processa">
            <div class="campo">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" minlength="3" required>
            </div>

            <div class="campo">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" minlength="3" required>
            </div>

            <button type="submit">Cadastrar</button>
        </form>

        <div id="listar">Listar</div>
        <div id="resultado" ></div>
    </div>
 </main>