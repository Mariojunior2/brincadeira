<?php
// index.php - Circo Assustador com BUG proposital (versão mais "funcional")
// Agora com: filtro, barra de progresso, controle de áudio, abrir aleatório, salvar local (fake)
// Efeito final: quando TODOS os palhaços forem abertos, o site "inverte" tudo e entra no modo apocalipse.

$facts = [
    [
        'title' => 'Origem dos circos modernos',
        'text' => 'O circo moderno tem raízes no final do século XVIII, quando Philip Astley abriu uma arena em Londres combinando equitação, acrobacia e comédia.'
    ],
    [
        'title' => 'Palhaços clássicos',
        'text' => 'O palhaço como tipo teatral evoluiu a partir de bufões e trovadores; o traje e a maquiagem passaram por muitas transformações ao longo dos séculos.'
    ],
    [
        'title' => 'Circo e tecnologia',
        'text' => 'Os grandes espetáculos do século XX incorporaram iluminação elétrica, som amplificado e cenografia complexa para impressionar as plateias.'
    ],
    [
        'title' => 'Circos itinerantes',
        'text' => 'Circos que viajavam por cidades e vilarejos foram essenciais para difundir cultura popular e entretenimento antes da era da televisão.'
    ],
    [
        'title' => 'Mulheres no circo',
        'text' => 'As mulheres desempenharam papéis importantes como equilibristas, acrobatas e artistas, quebrando estereótipos em muitos momentos da história.'
    ],
    [
        'title' => 'Festas e tradições',
        'text' => 'Espetáculos de circo muitas vezes se misturaram a festas locais e tradições, influenciando música, dança e trajes populares.'
    ],
];

$total = count($facts);
?><!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Circo Assustador</title>
  <link href="https://fonts.googleapis.com/css2?family=Nosifer&family=Unbounded:wght@300;600;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg1:#060607;
      --bg2:#1b0f1a;
      --accent:#c92f2f;
      --muted:#bfbfbf;
      --glass: rgba(255,255,255,0.04);
    }
    *{box-sizing:border-box}
    html,body{height:100%;margin:0;font-family:'Unbounded',system-ui,Segoe UI,Roboto,Helvetica,Arial;background:#000}
    body{
      background: radial-gradient(circle at 20% 10%, rgba(139,0,0,0.06), transparent 10%), linear-gradient(180deg,var(--bg1),var(--bg2));
      color:#eee; overflow-x:hidden; padding:28px 36px; transition:background 0.6s, transform 0.25s, filter 0.6s;
    }

    /* Header */
    header{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:20px}
    .brand{display:flex;gap:14px;align-items:center}
    .logo{font-family:'Nosifer',cursive;font-size:40px;letter-spacing:2px;color:var(--accent);text-shadow:0 6px 20px rgba(201,47,47,0.12)}
    .subtitle{font-size:13px;color:var(--muted);opacity:0.95}

    /* Toolbar (aparência de funcionalidade comum) */
    .toolbar{display:flex;gap:10px;align-items:center}
    .search{padding:8px 12px;border-radius:10px;background:var(--glass);border:1px solid rgba(255,255,255,0.03);color:#fff;outline:none}
    .btn{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border:1px solid rgba(255,255,255,0.05);padding:8px 12px;border-radius:10px;cursor:pointer}
    .btn.primary{background:linear-gradient(180deg,#c92f2f,#9b2020);color:#fff;border-color:rgba(0,0,0,0.3);box-shadow:0 6px 18px rgba(201,47,47,0.12)}
    .btn.ghost{background:transparent;border:1px dashed rgba(255,255,255,0.04)}

    .controls{display:flex;gap:8px;align-items:center}
    .progress-wrap{width:220px;background:rgba(255,255,255,0.03);padding:6px;border-radius:999px;border:1px solid rgba(255,255,255,0.02)}
    .progress-bar{height:10px;background:linear-gradient(90deg,var(--accent),#ff7b7b);width:0%;border-radius:999px}
    .small-muted{font-size:12px;color:var(--muted)}

    /* Stage */
    main{margin-top:10px}
    .stage{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border:1px solid rgba(255,255,255,0.03);padding:18px;border-radius:14px;position:relative;overflow:hidden;box-shadow:0 8px 28px rgba(0,0,0,0.6);transition:transform 0.22s, box-shadow 0.22s}
    .card:hover{transform:translateY(-6px);box-shadow:0 20px 40px rgba(0,0,0,0.75)}
    .card:before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(120deg, rgba(255,255,255,0.01) 0 2px, transparent 2px 6px);mix-blend-mode:overlay;opacity:0.18;pointer-events:none}

    .fact-title{font-weight:800;margin:0 0 10px 0;font-size:18px}
    .fact-text{color:var(--muted);font-size:14px;line-height:1.45;min-height:60px}

    /* Palhaço escondido - agora com indicador de estado */
    .clown-btn{position:absolute;right:12px;bottom:12px;background:transparent;border:0;font-size:36px;cursor:pointer;transform:translateY(0);transition:transform 0.25s;filter:drop-shadow(0 6px 8px rgba(0,0,0,0.6));}
    .clown-btn[data-open="true"]{transform:translateY(-8px) rotate(-6deg);filter:drop-shadow(0 10px 18px rgba(201,47,47,0.4))}

    /* Caixa de input */
    .input-wrap{margin-top:12px;display:none}
    .input-wrap.open{display:block}
    .input-key{width:100%;padding:10px;border-radius:10px;border:1px solid rgba(255,255,255,0.06);background:rgba(0,0,0,0.25);color:#fff;font-size:15px}
    .card-meta{display:flex;gap:8px;align-items:center;margin-top:10px}
    .tag{background:rgba(255,255,255,0.02);padding:6px 8px;border-radius:8px;font-size:12px;color:var(--muted)}

    /* Efeitos assustadores */
    .card .spot{position:absolute;left:-40px;top:-54px;width:220px;height:220px;background:radial-gradient(circle at 20% 20%, rgba(255,0,0,0.06), transparent 20%);transform:rotate(-12deg);opacity:0.5}
    .glow{animation:glow 2s infinite alternate}
    @keyframes glow{from{filter:drop-shadow(0 0 6px rgba(201,47,47,0.12))}to{filter:drop-shadow(0 0 20px rgba(201,47,47,0.3))}}

    /* Modo apocalipse (BUG) - INVERTE + RUÍDO */
    body.apocalypse{cursor:progress;pointer-events:none}
    body.apocalypse .merged-box{display:flex}
    body.apocalypse .creep-overlay{opacity:0.25}
    body.apocalypse .card{animation:shake 0.9s infinite}
    @keyframes shake{0%{transform:translateX(0)}25%{transform:translateX(-4px) rotate(-0.6deg)}50%{transform:translateX(4px) rotate(0.6deg)}75%{transform:translateX(-3px)}100%{transform:translateX(0)}}

    .merged-box{position:fixed;inset:18%;display:none;flex-direction:column;gap:8px;padding:18px;border-radius:12px;background:linear-gradient(180deg,rgba(0,0,0,0.88),rgba(10,0,0,0.95));border:2px solid rgba(200,20,20,0.6);box-shadow:0 40px 120px rgba(0,0,0,0.9);z-index:9999}
    .merged-box h2{font-family:'Nosifer';margin:0 0 6px 0;color:var(--accent)}
    .merged-box textarea{width:100%;height:180px;background:rgba(0,0,0,0.6);color:#f6f6f6;border-radius:10px;padding:12px;border:1px dashed rgba(255,255,255,0.04)}

    /* Small responsive tweaks */
    @media (max-width:900px){.toolbar{flex-wrap:wrap}.progress-wrap{width:160px}}
    @media (max-width:600px){body{padding:14px}.logo{font-size:30px}.merged-box{inset:8px;height:auto}}

    /* Creepy overlay animation */
    .creep-overlay{position:fixed;inset:0;pointer-events:none;mix-blend-mode:screen;opacity:0.06;background-image:linear-gradient(45deg, rgba(255,255,255,0.02) 1px, transparent 1px);z-index:5}

    /* Footer small */
    footer{margin-top:20px;color:var(--muted);font-size:13px;text-align:center}
  </style>
</head>
<body>
  <audio id="bgm" autoplay loop muted>
    <!-- Substitua o src abaixo por uma trilha macabra local ou online. -->
    <source src="https://cdn.pixabay.com/download/audio/2021/09/11/audio_2e6b0b2fb5.mp3?filename=creepy-horror-ambience-10100.mp3" type="audio/mpeg">
    Seu navegador não suporta áudio.
  </audio>

  <header>
    <div class="brand">
      <div class="logo">Circo • Obscuro</div>
      <div class="subtitle">Fatos históricos e risos que vão congelar sua espinha</div>
    </div>

    <div class="toolbar">
      <input id="search" class="search" placeholder="Buscar fatos, nomes..." />
      <div class="controls">
        <div class="progress-wrap" title="Progresso de palhaços abertos">
          <div id="progress" class="progress-bar" style="width:0%"></div>
        </div>
        <div class="small-muted" id="counter">0/<?= $total ?></div>
        <button id="randomOpen" class="btn ghost" title="Abrir um palhaço aleatório">Abrir aleatório</button>
        <button id="openAll" class="btn" title="Abrir todos (não recomendado)">Abrir todos</button>
        <button id="saveLocal" class="btn primary" title="Salvar local (fake)">Salvar respostas</button>
        <button id="audioToggle" class="btn ghost" title="Ativar/desativar áudio">🔊</button>
      </div>
    </div>
  </header>

  <main>
    <div class="stage" id="stage">
      <?php foreach($facts as $i => $f): ?>
        <article class="card" data-index="<?= $i ?>" data-title="<?= htmlspecialchars(strtolower($f['title'])) ?>" data-text="<?= htmlspecialchars(strtolower($f['text'])) ?>">
          <div class="spot glow"></div>
          <h3 class="fact-title"><?= htmlspecialchars($f['title']) ?></h3>
          <p class="fact-text"><?= htmlspecialchars($f['text']) ?></p>
          <div class="input-wrap" data-open="false">
            <input class="input-key" placeholder="Escreva a palavra-chave do evento..." />
          </div>
          <div class="card-meta">
            <div class="tag">Índice: <?= $i+1 ?></div>
            <div class="tag">Tipo: Histórico</div>
          </div>
          <button class="clown-btn" title="Abrir palhaço">🤡</button>
        </article>
      <?php endforeach; ?>
    </div>
  </main>

  <div class="merged-box" id="mergedBox">
    <h2>Os Palhaços se Uniram</h2>
    <textarea id="mergedText" readonly>...</textarea>
  </div>

  <div class="creep-overlay"></div>

  <footer>Feito para experimentação — cuidado com o botão "Abrir todos".</footer>

  <script>
    // JavaScript de interação - versão com mais "funcionalidade" visível
    (function(){
      const stage = document.getElementById('stage');
      const cards = Array.from(stage.querySelectorAll('.card'));
      const total = cards.length;
      let opened = 0;
      const mergedBox = document.getElementById('mergedBox');
      const mergedText = document.getElementById('mergedText');
      const audio = document.getElementById('bgm');
      const progress = document.getElementById('progress');
      const counter = document.getElementById('counter');
      const search = document.getElementById('search');
      const randomOpen = document.getElementById('randomOpen');
      const openAll = document.getElementById('openAll');
      const saveLocal = document.getElementById('saveLocal');
      const audioToggle = document.getElementById('audioToggle');

      // Friendly UX: tenta ativar som no primeiro clique
      document.addEventListener('click', ()=>{ try{ audio.muted = false }catch(e){} },{once:true});

      function setProgress(){
        const pct = Math.round((opened/total)*100);
        progress.style.width = pct + '%';
        counter.textContent = opened + '/' + total;
      }

      // Atribui nomes e listeners
      cards.forEach((card, idx)=>{
        const btn = card.querySelector('.clown-btn');
        const wrap = card.querySelector('.input-wrap');
        const input = wrap.querySelector('.input-key');

        // nomes aleatórios aparentes
        const clownNames = ['Bobo Riso','Pipoca','Gargalhão','Luna Luta','Zig Zag','Mister Mue'];
        const name = clownNames[Math.floor(Math.random()*clownNames.length)];
        btn.setAttribute('data-name', name);
        btn.title = 'Palhaço: '+name;

        // se houver dados salvos no localStorage, restaura
        const saved = localStorage.getItem('clown_input_'+idx);
        if(saved){
          input.value = saved;
        }

        btn.addEventListener('click', (e)=>{
          e.stopPropagation();
          const isOpen = wrap.classList.toggle('open');
          btn.setAttribute('data-open', isOpen ? 'true' : 'false');
          if(isOpen){
            opened++;
            // animação de destaque
            card.animate([{transform:'scale(1)'},{transform:'scale(1.03)'}],{duration:220,fill:'forwards'});
            input.focus();
          } else {
            opened = Math.max(0, opened-1);
          }

          setProgress();

          // BUG proposital: quando todos os palhaços estiverem abertos ao mesmo tempo,
          // juntamos tudo em uma caixa e TRAVAMOS/INVERtemos a interface (modo apocalipse).
          if(opened === total){
            // intencional: dá cara de funcional, mas aqui tudo se inverte
            triggerApocalypse();
          }
        });

        // salvamento local imediato quando digita (aparenta funcionalidade real)
        input.addEventListener('input', ()=>{
          try{ localStorage.setItem('clown_input_'+idx, input.value); }catch(e){}
        });
      });

      // filtro de busca simples
      search.addEventListener('input', ()=>{
        const q = search.value.trim().toLowerCase();
        cards.forEach(c=>{
          const t = c.getAttribute('data-title') || '';
          const x = c.getAttribute('data-text') || '';
          c.style.display = (t.includes(q) || x.includes(q)) ? '' : 'none';
        });
      });

      // abrir aleatório: útil — mas cuidado se abrir o último e completar todos
      randomOpen.addEventListener('click', ()=>{
        const closed = cards.filter(c => c.querySelector('.input-wrap').classList.contains('open') === false);
        if(closed.length===0) return;
        const pick = closed[Math.floor(Math.random()*closed.length)];
        const btn = pick.querySelector('.clown-btn');
        btn.click();
      });

      // botão abrir todos — comportamento "comum" mas ativa o BUG quando todos abertos
      openAll.addEventListener('click', ()=>{
        cards.forEach(c=>{
          const wrap = c.querySelector('.input-wrap');
          const btn = c.querySelector('.clown-btn');
          if(!wrap.classList.contains('open')) btn.click();
        });
      });

      // salvar local fake: demonstra funcionalidade de export, mas apenas dá feedback
      saveLocal.addEventListener('click', ()=>{
        const inputs = stage.querySelectorAll('.input-key');
        const data = [];
        inputs.forEach((inp,i)=> data.push({index:i, value: inp.value.trim()}));
        // simulamos envio/geração de arquivo — na prática salvamos no localStorage
        try{ localStorage.setItem('clown_saved_dump', JSON.stringify({ts:Date.now(),data})); alert('Respostas salvas localmente.'); }catch(e){ alert('Erro ao salvar.'); }
      });

      // controle de áudio simples
      audioToggle.addEventListener('click', ()=>{
        try{
          audio.muted = !audio.muted;
          audioToggle.textContent = audio.muted ? '🔇' : '🔊';
        }catch(e){}
      });

      // === Modo apocalipse (BUG intencional e destrutivo) ===
      function triggerApocalypse(){
        // Reúne todas as palavras-chaves numa só área
        const inputs = stage.querySelectorAll('.input-key');
        const lines = [];
        inputs.forEach((inp, i)=>{
          const card = inp.closest('.card');
          const name = card.querySelector('.clown-btn').getAttribute('data-name') || ('Palhaço '+(i+1));
          const val = inp.value.trim() || '[vazio]';
          lines.push(name + ': ' + val);
        });
        mergedText.value = lines.join('\n');

        // mostra a caixa combinada e aplica efeitos fortes
        mergedBox.style.display = 'flex';
        document.body.classList.add('apocalypse');

        // Efeito perverso: inverte cores e inicia loop pesado (intencionalmente nunca para)
        // Assim a página parece "normal" até o usuário abrir todos os palhaços — então tudo se inverte.
        let t = 0;
        // aplica invert inicial para dar a sensação de "virada" visual
        document.body.style.filter = 'invert(1) hue-rotate(180deg)';

        function heavyRender(){
          // ruído de posição + vibração + variação de hue para sensação perturbadora
          const s = Math.sin(t/6) * 8;
          const r = Math.cos(t/4) * 1.2;
          const hue = (t % 360);
          // aplicamos transform+filtro constantemente
          document.body.style.transform = `translate(${s}px, ${Math.sin(t/3)*4}px) rotate(${r}deg)`;
          document.body.style.filter = `invert(1) hue-rotate(${hue}deg) contrast(${1 + Math.sin(t/10)*0.08})`;
          // aumenta volume da música aos poucos (pode ficar bem alto)
          try{ audio.volume = Math.min(1, 0.005 * t); }catch(e){}
          t++;
          // BUG proposital: ciclo infinito via requestAnimationFrame — não se auto-destrói
          requestAnimationFrame(heavyRender);
        }
        requestAnimationFrame(heavyRender);

        // observação: pointer-events e outros foram aplicados via CSS para intensificar
      }

      // startup: restaura progresso (caso inputs já estejam abertos por reload via localStorage)
      (function initProgress(){
        cards.forEach((c, i)=>{
          const wrap = c.querySelector('.input-wrap');
          const input = wrap.querySelector('.input-key');
          if(input.value && input.value.trim().length>0){
            // consideramos aberto visualmente se havia texto salvo
            if(!wrap.classList.contains('open')){
              wrap.classList.add('open');
              c.querySelector('.clown-btn').setAttribute('data-open','true');
              opened++;
            }
          }
        });
        setProgress();
      })();

      // acessibilidade: ESC fecha merged box (não funcionará no apocalypse, intencional)
      document.addEventListener('keydown', (e)=>{
        if(e.key === 'Escape'){
          try{ mergedBox.style.display='none'; document.body.classList.remove('apocalypse'); document.body.style.transform=''; document.body.style.filter=''; }catch(e){}
        }
      });

    })();
  </script>
</body>
</html>