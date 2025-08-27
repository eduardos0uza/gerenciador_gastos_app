<!-- Seção Quem Somos -->
<section id="quem-somos" style="padding:60px 20px; background:#f5f5f5; color:#333;">
    <div class="container" style="max-width:1200px; margin:0 auto;">
        <h2 style="text-align:center; font-size:36px; margin-bottom:50px; font-family:'Arial',sans-serif;">Quem Somos</h2>
        <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:40px;">

            <!-- Bloco 1 -->
            <div style="flex:1; min-width:300px; max-width:500px; background:#fff; padding:30px; border-radius:20px; box-shadow:0 5px 20px rgba(0,0,0,0.1); text-align:center; transition:all 0.3s ease;">
                <img src="sua-imagem.jpg" alt="Equipe" style="width:100%; max-width:200px; border-radius:15px; margin-bottom:20px;">
                <p style="font-size:16px; line-height:1.6;">Somos uma equipe dedicada a oferecer soluções completas de gestão financeira para empresas de todos os portes. Nosso objetivo é otimizar processos, reduzir custos e aumentar a eficiência.</p>
            </div>

            <!-- Bloco 2 -->
            <div style="flex:1; min-width:300px; max-width:500px; background:#fff; padding:30px; border-radius:20px; box-shadow:0 5px 20px rgba(0,0,0,0.1); text-align:center; transition:all 0.3s ease;">
                <img src="sua-imagem-2.jpg" alt="Missão" style="width:100%; max-width:200px; border-radius:15px; margin-bottom:20px;">
                <p style="font-size:16px; line-height:1.6;">Nossa missão é transformar a forma como você gerencia suas finanças, proporcionando clareza, controle e crescimento sustentável para o seu negócio.</p>
            </div>

        </div>
    </div>
</section>

<style>
/* Efeito hover elegante nos blocos */
#quem-somos div[style*="box-shadow"] {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
#quem-somos div[style*="box-shadow"]:hover {
    transform: translateY(-5px);
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

/* Responsividade */
@media(max-width:768px){
    #quem-somos div[style*="box-shadow"] {
        max-width:90%;
    }
}
</style>
