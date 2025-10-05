document.addEventListener("DOMContentLoaded", function()
{
    limpaDados();
    getDataAtual();

    const botao = document.getElementById("derrubar");
    if (botao) 
        {
        botao.addEventListener("click", function() 
        {
            document.body.classList.add("caindo");
        });
        }

    //Funções para o envio do formulário
    const form = document.getElementById("processa");
    if (form) 
    {
        form.addEventListener("submit", function(e)
        {
            e.preventDefault();
            if(!validaNome())
                {
                alert("ERRO: Use apenas letras e espaços no nome.");
                return;
                }
            
            const nome  = document.getElementById("nome").value.trim();
            const email = document.getElementById("email").value.trim();

            fetch('insert.php', 
            {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nome=${encodeURIComponent(nome)}&email=${encodeURIComponent(email)}`
            })
            .then(res => res.text())
    .       then(resposta => {
            if (resposta == "1") 
            {
                alert("Cadastro realizado com sucesso!");
            } 
            else {
                alert("Falha ao cadastrar: email já existe ou erro no servidor.");
            }
            })
            .catch(err => console.error(err));
            document.getElementById("nome").value = "";
            document.getElementById("email").value = "";
        });
    }

    //Funções para listar os clientes
    const listar = document.getElementById("listar");
    if (listar)
    {
        listar.addEventListener("click", function() 
        {
            fetch('listar.php')
                .then(res => res.text())
                .then(html => {
                    const resultadoDiv = document.getElementById("resultado");
                    if (resultadoDiv) 
                    {
                        resultadoDiv.innerHTML = html;
                    }
                })
                .catch(err => console.error(err));
        });
    }
});


function limpaDados()
{
    localStorage.clear();
    sessionStorage.clear();
};

function getDataAtual()
{
    const dt = new Date();
    const dia  = String(dt.getDate()).padStart(2, '0');
    const mes  = String(dt.getMonth() + 1).padStart(2, '0'); 
    const ano  = dt.getFullYear();
    const dtDia = document.getElementById("dataAtual");
    if (dtDia) 
    {
        dtDia.textContent = `${dia}/${mes}/${ano}`;
    }
};

function validaNome()
{
    const nome = document.getElementById("nome").value;
    return /^[A-Za-zÀ-ÿ\s]+$/.test(nome);
}

