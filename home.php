<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinanceMax - Soluções Financeiras</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', sans-serif;
        line-height: 1.6;
        color: #2c3e50;
        background: #f9fafb;
        scroll-behavior: smooth;
    }

    /* Navbar */
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 50px;
        background: #fff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom-left-radius: 15px;
        border-bottom-right-radius: 15px;
        transition: 0.4s;
    }

    header.sticky {
        background: #2563eb;
        color: #fff;
    }

    .logo {
        font-size: 28px;
        font-weight: 800;
        color: #2563eb;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: 0.4s;
    }

    .logo i {
        font-size: 32px;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 25px;
    }

    nav ul li a {
        color: #2c3e50;
        text-decoration: none;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 12px;
        transition: 0.4s;
    }

    nav ul li a:hover {
        color: #fbbf24;
        transform: translateY(-3px);
    }

    .btn {
        background: linear-gradient(90deg, #2563eb, #1e40af);
        color: #fff;
        padding: 12px 28px;
        border-radius: 30px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.4s;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .btn:hover {
        transform: scale(1.05);
        background: linear-gradient(90deg, #1e40af, #2563eb);
    }

    /* Hero */
    .hero {
        background: linear-gradient(rgba(0, 0, 0, 0.35), rgba(0, 0, 0, 0.35)),
            url('https://images.unsplash.com/photo-1556742400-b5c9f92d70e7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w5MTI2NzB8MHwxfHNlYXJjaHwxfHxmaW5hbmNlJTIwYnVzaW5lc3N8ZW58MHx8fHwxNjkwMDI0NTY5&ixlib=rb-4.0.3&q=80&w=1080') no-repeat center/cover;
        position: relative;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        overflow: hidden;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        color: #fff;
        max-width: 800px;
        padding: 30px 20px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
    }

    .hero h2 {
        font-size: 56px;
        font-weight: 800;
        margin-bottom: 20px;
        color: #fff;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 1s forwards 0.3s;
    }

    .hero p {
        font-size: 24px;
        margin-bottom: 30px;
        color: #1e3a8a;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 1s forwards 0.5s;
    }

    .hero .btn {
        margin: 0 10px;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 1s forwards 0.7s;
    }

    /* Gráfico animado */
    .hero .graph {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 25px 30px;
        margin-top: 30px;
        color: #2563eb;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
    }

    .graph-bar {
        width: 220px;
        height: 28px;
        background: #e5e7eb;
        border-radius: 15px;
        overflow: hidden;
        margin: 12px 0;
    }

    .graph-fill {
        height: 100%;
        width: 0%;
        background: #2563eb;
        border-radius: 15px;
        transition: 1.2s ease-in-out;
    }

    /* Keyframes */
    @keyframes fadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Seções */
    section {
        padding: 80px 20px;
        max-width: 1200px;
        margin: auto;
    }

    section h2 {
        text-align: center;
        font-size: 36px;
        margin-bottom: 50px;
        color: #2563eb;
        position: relative;
    }

    section h2::after {
        content: "";
        display: block;
        width: 60px;
        height: 4px;
        background: #1e3a8a;
        margin: 10px auto 0;
        border-radius: 2px;
    }

    /* Cards de serviços */
    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
    }

    .card {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        transition: 0.5s;
        opacity: 0;
        transform: translateY(30px);
    }

    .card.show {
        opacity: 1;
        transform: translateY(0);
    }

    .card i {
        font-size: 42px;
        color: #2563eb;
        margin-bottom: 20px;
    }

    .card h3 {
        margin-bottom: 12px;
        font-size: 24px;
        color: #2563eb;
    }

    .card p {
        color: #555;
        line-height: 1.6;
    }

    /* Planos */
    .plans {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 25px;
    }

    .plan {
        background: #fff;
        border-radius: 25px;
        padding: 40px 30px;
        text-align: center;
        flex: 1 1 280px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        transition: 0.5s;
        opacity: 0;
        transform: translateY(30px);
    }

    .plan.show {
        opacity: 1;
        transform: translateY(0);
    }

    .plan.popular {
        background: #2563eb;
        color: #fff;
        transform: scale(1.05);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.2);
    }

    .plan h4,
    .plan h3,
    .plan p {
        margin-bottom: 15px;
    }

    .plan a.btn {
        display: inline-block;
        background: #fff;
        color: #2563eb;
        padding: 12px 28px;
        border-radius: 30px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }

    .plan.popular a.btn {
        background: #fbbf24;
        color: #fff;
    }

    .plan a.btn:hover {
        background: #f59e0b;
        color: #fff;
    }

    /* Sobre FinanceMax */
    #sobre {
        background: #f9fafb;
    }

    .sobre-container {
        max-width: 1000px;
        margin: auto;
        text-align: center;
        padding: 40px 20px;
        border-radius: 15px;
    }

    .sobre-container p {
        margin-bottom: 20px;
        color: #2c3e50;
        line-height: 1.7;
        font-size: 18px;
    }

    .sobre-container ul {
        list-style: none;
        padding: 0;
        display: inline-block;
        text-align: left;
        margin-top: 20px;
    }

    .sobre-container ul li {
        margin-bottom: 12px;
        font-size: 16px;
        position: relative;
        padding-left: 25px;
        color: #2563eb;
    }

    .sobre-container ul li::before {
        content: "\f00c";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 0;
        color: #fbbf24;
    }

    /* Contato cards */
    .contact {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 30px;
    }

    .contact-box {
        background: #fff;
        flex: 1 1 250px;
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        opacity: 0;
        transform: translateY(30px);
        transition: 0.5s;
    }

    .contact-box.show {
        opacity: 1;
        transform: translateY(0);
    }

    .contact-box i {
        font-size: 30px;
        color: #2563eb;
        margin-bottom: 12px;
        display: block;
    }

    .contact-box p {
        margin: 6px 0;
        font-size: 16px;
    }

    /* Footer Moderno */
    footer {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #f1f5f9;
        padding: 60px 20px 20px 20px;
        font-family: 'Inter', sans-serif;
        border-radius: 20px 20px 0 0;
    }

    .footer-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 30px;
        max-width: 1200px;
        margin: auto;
    }

    .footer-section {
        flex: 1 1 220px;
    }

    .footer-section h3 {
        margin-bottom: 15px;
        color: #fbbf24;
        font-size: 18px;
        position: relative;
    }

    .footer-section h3::after {
        content: "";
        display: block;
        width: 40px;
        height: 3px;
        background: #fbbf24;
        margin-top: 6px;
        border-radius: 2px;
    }

    .footer-section p,
    .footer-section li {
        margin: 6px 0;
        font-size: 14px;
        color: #f1f5f9;
        line-height: 1.5;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
    }

    .footer-section ul li a {
        color: #f1f5f9;
        text-decoration: none;
        position: relative;
        display: inline-block;
        transition: 0.3s;
    }

    .footer-section ul li a::after {
        content: "";
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 0;
        background: #fbbf24;
        transition: 0.3s;
    }

    .footer-section ul li a:hover::after {
        width: 100%;
    }

    .footer-section ul li a:hover {
        color: #fbbf24;
    }

    .footer-section i {
        margin-right: 6px;
        color: #fbbf24;
    }

    .footer-bottom {
        text-align: center;
        margin-top: 40px;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        padding-top: 20px;
        font-size: 13px;
        color: #f1f5f9;
    }

    @media(max-width:900px) {
        .footer-container {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
    }
    </style>
</head>

<body>

    <!-- Navbar -->
    <header id="navbar">
        <h1 class="logo"><i class="fas fa-coins"></i> FinanceMax</h1>
        <nav>
            <ul>
                <li><a href="#servicos">Serviços</a></li>
                <li><a href="#valores">Planos</a></li>
                <li><a href="#sobre">Sobre</a></li>
                <li><a href="#contato">Contato</a></li>
                <li><a class="btn" href="#consulta">Começar Agora</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <h2>Soluções Financeiras Inteligentes</h2>
            <p>Transforme sua vida financeira com nossos serviços.</p>
            <a href="#consulta" class="btn">Consulta Gratuita</a>
            <a href="#sobre" class="btn">Saiba Mais</a>
            <div class="graph">
                <p>Rendimento Mensal</p>
                <div class="graph-bar">
                    <div class="graph-fill"></div>
                </div>
                <p>+12.5% | R$ 47.350</p>
            </div>
        </div>
    </section>

    <!-- Serviços -->
    <section id="servicos">
        <h2>Nossos Serviços</h2>
        <div class="cards">
            <div class="card"><i class="fas fa-chart-line"></i>
                <h3>Planejamento Financeiro</h3>
                <p>Estratégias personalizadas para organizar suas finanças.</p>
            </div>
            <div class="card"><i class="fas fa-wallet"></i>
                <h3>Investimentos</h3>
                <p>Portfólios diversificados com consultoria especializada.</p>
            </div>
            <div class="card"><i class="fas fa-shield-alt"></i>
                <h3>Seguros</h3>
                <p>Proteção completa para você e sua família.</p>
            </div>
            <div class="card"><i class="fas fa-hand-holding-usd"></i>
                <h3>Crédito e Financiamento</h3>
                <p>Soluções com as melhores condições do mercado.</p>
            </div>
            <div class="card"><i class="fas fa-piggy-bank"></i>
                <h3>Previdência Privada</h3>
                <p>Planeje sua aposentadoria com segurança.</p>
            </div>
            <div class="card"><i class="fas fa-briefcase"></i>
                <h3>Consultoria Empresarial</h3>
                <p>Gestão de fluxo de caixa e planejamento tributário.</p>
            </div>
        </div>
    </section>

    <!-- Sobre FinanceMax -->
    <section id="sobre">
        <h2>Sobre a FinanceMax</h2>
        <div class="sobre-container">
            <p>Com mais de 15 anos de experiência no mercado financeiro, somos especializados em oferecer soluções
                personalizadas que atendem às necessidades específicas de cada cliente.</p>
            <p>Nossa equipe é formada por profissionais certificados e altamente qualificados, comprometidos em ajudar
                você a alcançar seus objetivos financeiros com segurança e transparência.</p>
            <ul>
                <li>Equipe certificada e especializada</li>
                <li>Atendimento personalizado 24/7</li>
                <li>Tecnologia de ponta em segurança</li>
            </ul>
        </div>
    </section>

    <!-- Planos -->
    <section id="valores">
        <h2>Nossos Planos</h2>
        <div class="plans">
            <div class="plan">
                <h4>Plano Básico</h4>
                <h3>R$ 97/mês</h3>
                <p>Consultoria mensal (1h)</p>
                <p>Planejamento financeiro básico</p>
                <a href="#consulta" class="btn">Começar Agora</a>
            </div>
            <div class="plan popular">
                <h4>Plano Profissional</h4>
                <h3>R$ 197/mês</h3>
                <p>Consultoria semanal (2h)</p>
                <p>Gestão de investimentos</p>
                <a href="#consulta" class="btn">Escolher Plano</a>
            </div>
            <div class="plan">
                <h4>Plano Premium</h4>
                <h3>R$ 397/mês</h3>
                <p>Consultoria ilimitada + gestor dedicado</p>
                <p>Assessoria tributária</p>
                <a href="#consulta" class="btn">Falar com Especialista</a>
            </div>
        </div>
    </section>

    <!-- Contato -->
    <section id="contato">
        <h2>Contato</h2>
        <div class="contact">
            <div class="contact-box"><i class="fas fa-phone"></i>
                <p>(11) 9999-8888</p>
                <p>(11) 3456-7890</p>
            </div>
            <div class="contact-box"><i class="fas fa-envelope"></i>
                <p>contato@financemax.com.br</p>
                <p>atendimento@financemax.com.br</p>
            </div>
            <div class="contact-box"><i class="fas fa-map-marker-alt"></i>
                <p>Av. Paulista, 1234</p>
                <p>São Paulo - SP</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>FinanceMax</h3>
                <p>Transformando vidas através de soluções financeiras inteligentes e personalizadas.</p>
            </div>
            <div class="footer-section">
                <h3>Serviços</h3>
                <ul>
                    <li><a href="#servicos">Planejamento Financeiro</a></li>
                    <li><a href="#servicos">Investimentos</a></li>
                    <li><a href="#servicos">Seguros</a></li>
                    <li><a href="#servicos">Previdência</a></li>
                    <li><a href="#valores">Ver Valores</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Empresa</h3>
                <ul>
                    <li><a href="#sobre">Sobre Nós</a></li>
                    <li><a href="#equipe">Nossa Equipe</a></li>
                    <li><a href="#carreiras">Carreiras</a></li>
                    <li><a href="#imprensa">Imprensa</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contato</h3>
                <p><i class="fas fa-phone"></i> (11) 9999-8888</p>
                <p><i class="fas fa-envelope"></i> contato@financemax.com.br</p>
                <p><i class="fas fa-map-marker-alt"></i> Av. Paulista, 1234, São Paulo - SP</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 FinanceMax - Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
    // Gráfico animado
    window.addEventListener('load', () => {
        document.querySelector('.graph-fill').style.width = '60%';
    });

    // Scroll suave e animação de entrada
    const cards = document.querySelectorAll('.card');
    const plans = document.querySelectorAll('.plan');
    const contactBoxes = document.querySelectorAll('.contact-box');

    function revealOnScroll(elements) {
        const triggerBottom = window.innerHeight * 0.85;
        elements.forEach(el => {
            const top = el.getBoundingClientRect().top;
            if (top < triggerBottom) el.classList.add('show');
        });
    }

    window.addEventListener('scroll', () => {
        revealOnScroll(cards);
        revealOnScroll(plans);
        revealOnScroll(contactBoxes);
    });
    revealOnScroll(cards);
    revealOnScroll(plans);
    revealOnScroll(contactBoxes);
    </script>
</body>

</html>