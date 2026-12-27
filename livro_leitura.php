<?php
    session_start();
    $id_usuario = $_SESSION["id_usuario"] ?? null;
    $id_livro = $_GET['id'] ?? null;
    $_SESSION["id_livro"] = $id_livro;
    include("database.php");
    $sql = "SELECT endereco_conteudo, nome FROM livro WHERE isbn_livro = $id_livro";
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();
    $adress = $row['endereco_conteudo'];
    $nome = $row['nome'];
    echo $adress;

    include("add_to_lendo.php");
    if (!add_to_lendo($conn, $id_livro, $id_usuario)) {
        die("Não foi possível adicionar o livro à lista Lendo.");
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nome ?></title>
    <link rel="stylesheet" href="livro.css">
</head>
<body>

    <div id="page-scroll">
        <?php

        $textStr = file_get_contents($adress);
        $textArray = str_split($textStr);
        $charAmount = 0;
        $pageNumber = 1;
        $counterBlank = true;
        foreach ($textArray as $char) {
            if ($charAmount == 0) {
                echo "<div class='page' onclick='Leitor.ler_texto(id)' id='$pageNumber'> <p>";
            }

            if($char != "") {
                $counterBlank = false;
            }

            if (($char == "") && ($counterBlank == false)) {
                echo "</p> </div>";
                $pageNumber += 1;
                $charAmount = 0;
                continue;
            }
            echo $char;
            $charAmount += 1;
        }
        ?>
    </div>

    <div id="menu"> 
        <div id="sair" onclick="sair()">
            <img src="src/exit-icon.svg">
        </div>
        <div id="controle">
            <div onclick="PaginaAnterior()" id="pagina-atras">
                <img src="src/backward-icon.svg">
            </div>
            <div onclick="resume()" id="play">
                <img src="src/play-icon.svg">
            </div>
            <div onclick="proxPagina()" id="pagina-frente">
                <img src="src/forward-icon.svg">
            </div>
        </div>
        <div id="velocidade">
            <div onclick="Leitor.speed_down()" id="tartaruga">
                <img src="src/turtle-icon.svg">
            </div>
                
            <div onclick="Leitor.speed_up()" id="coelho">
                <img src="src/rabbit-icon.svg">
            </div>
        </div>
    </div>

    <form action="asy">
    </form>

    <script>
        function sair() {
             history.go(-1)
        }
        function menu() {
            window.location.href = 'index.php';
        }
    </script>
    <script>
        class Leitor {
            static restante = "";
            static utterance = null;
            static estado = "parado";
            static velocidade_voz = 2;
            
            static speed_up(){
                this.velocidade_voz += 0.25
                if (this.estado === "lendo") {

                this.sintetizador.cancel();

                this.iniciarLeitura();}
            }

            static speed_down(){
                if(this.velocidade_voz >= 1){
                    this.velocidade_voz -= 0.25
                    if (this.estado === "lendo") {

                        this.sintetizador.cancel();

                        this.iniciarLeitura();
                    }
                }
                else(alert("A velocidade está no minimo"))
            }

            static iniciarLeitura(elemento) {
                
                speechSynthesis.cancel();

            
                this.restante = elemento.innerText;

                this.lerRestante();
            }

            static lerRestante() {
                if (!this.restante.trim()) {
                    this.estado = "parado";
                    return;
                }

                this.utterance = new SpeechSynthesisUtterance(
                    this.restante
                );

                this.utterance.lang = "pt-BR";
                this.utterance.rate = this.velocidade_voz;
                this.utterance.onend = () => {
                    this.restante = "";
                    this.estado = "terminou";
                };

                this.utterance.onboundary = (evento) => {
                    if (evento.name === "word") {
                        const posicao = evento.charIndex;
                        this.restante = this.utterance.text.substring(posicao);
                    }
                };

                this.estado = "lendo";

                speechSynthesis.speak(this.utterance);
            }

            static pausarContinuar() {
                if (this.estado === "lendo") {
                    speechSynthesis.pause();
                    this.estado = "pausado";
                }

                else if (this.estado === "pausado") {
                    speechSynthesis.resume();
                    this.estado = "lendo";
                }
            }

        }   
    </script>
    <script>
        let paginaAtual
        let pagina
        console.log(typeof paginaAtual)

        async function resume() {
            if (Leitor.estado == "parado") {
                if (typeof paginaAtual == 'undefined') {
                    try {
                        const query = await fetch('async_livro.php?id_livro=<?php echo $id_livro?>')

                        if (!query.ok) {
                            throw new Error(`Error HTTP ${query.status}`)
                        }

                        const historico = await query.json();
                        pagina = historico.page
                        console.log(pagina)

                    } catch (error) {
                        console.error(error)
                    }
                }
                paginaAtual = document.getElementById(pagina).getElementsByTagName('p')[0];
                console.log(paginaAtual)
                Leitor.iniciarLeitura(paginaAtual)
                                 
            }
            else if (Leitor.estado == "lendo" || Leitor.estado == "pausado") {
                Leitor.pausarContinuar()
            }  
        }  
        
        function proxPagina() {
            if (typeof paginaAtual == "object") {
                pagina += 1
                console.log(pagina)
                paginaAtual = document.getElementById(pagina).getElementsByTagName('p')[0];
                console.log(paginaAtual)
                Leitor.iniciarLeitura(paginaAtual)
                saveProgress()
            }
        }
        
        function PaginaAnterior() {
            if (typeof paginaAtual == "object") {
                pagina -= 1
                paginaAtual = document.getElementById(pagina).getElementsByTagName('p')[0];
                console.log(paginaAtual)
                Leitor.iniciarLeitura(paginaAtual)
                saveProgress()
            }
        }

        setInterval(() => {
            if (Leitor.estado == "terminou") {
                pagina += 1
                paginaAtual = document.getElementById(pagina).getElementsByTagName('p')[0];
                console.log(paginaAtual)
                Leitor.iniciarLeitura(paginaAtual)
                saveProgress()
            }
        }, 5000);
        
        async function saveProgress() {
            try {
                console.log("enviando")
                const query = await fetch(`saveProgress.php?pagina=${pagina}`)

                if (!query.ok) {
                    throw new Error(`Error HTTP ${query.status}`)
                }
                console.log("recebido")
                const historico = await query;

                } catch (error) {
                    console.error(error)
                }
        }

    </script>
</body>
</html>
