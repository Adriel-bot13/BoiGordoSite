<!DOCTYPE html>
<html lang="pt-BR">

<head> <!-- é a cabeça (cérebro) do programa, contém os metadados -->
    <meta charset="UTF-8"> <!-- --identifica caracteres com acentos -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--configura a orientação do site-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="css/baseSite.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="shortcut icon" href="images/boi_gordo_logo.png" type="image/x-icon">


    <title>Fazenda Boi Obeso</title>
</head>

<body> <!-- é o corpo do programa, contém o que é possível visualizar -->
    <header> <!-- é o cabeçalho do programa, fica no início do programa-->
        <br>
        <img style="border-radius: 6px" src="images/boi_gordo_logo.png" alt="Logo do boi gordo">
        <h1>Fazenda Boi Obeso</h1> <!-- título -->
        <p>Especializada em Cria e Recria de Gado de Corte</p>

    </header>

    <nav class="navbar navbar-expand-lg nav-custom" data-bs-theme="dark">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="margin: 10px">
                <i class="bi bi-list text-light fs-2"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#sobre">Sobre</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#atividades">Atividades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#estrutura">Estrutura</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contato">Contato</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main> <!-- parte principal do programa -->
        <div class="dest"> <!-- div serve para dividir o código em layouts personalizados -->
            <p>Qualidade e Sustentabilidade na Produção de Gado de Corte!</p>
        </div>

        <section id="sobre"> <!-- seção serve para organizar o código -->
            <h2>Sobre nós</h2>
            <div class="msn">
                <img src="images/img1.jpg" alt="">
                <p>Somos uma fazenda referência na criação e recria de gado de corte, utilizando práticas sustentáveis e
                    manejo de alta qualidade.</p>
            </div>
        </section>

        <section id="atividades">
            <h2>Atividades</h2>
            <div class="msn">
                <img src="images/img2.jpg" alt="">
                <ul>
                    <li>Seleção Genética e Melhoramento</li>
                    <li>Manejo Nutricional para Cria e Recria</li>
                    <li>Sanidade Animal e Bem-Estar</li>
                    <li>Integração Lavoura-Pecuária</li>
                </ul>
            </div>
        </section>

        <section id="estrutura">
            <h2>Nossa Estrutura</h2>
            <div class="msn">
                <img src="images/img3.jpg" alt="">
                <p>Contamos com pastagens de qualidade, curral moderno áreas de confinamento e gestão eficiente de
                    rebanho.</p>
            </div>
        </section>

        <section id="contato">
            <h2>Contato</h2>
            <div class="msn">
                <img src="images/img4.jpg" alt="">
                <div>
                    <p>Email: contato@fazendanome.com</p>
                    <p>Telefone: (99) 99999-9999</p>
                </div>

            </div>
        </section>
    </main>

    <!-- Rodapé -->
    <footer>
        <?php require_once "_parts/_footer.php"; ?>
    </footer>
    <!-- finalizamos o main-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>