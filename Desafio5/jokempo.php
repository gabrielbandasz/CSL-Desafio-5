<?php
$opcoes = [1 => 'Pedra', 2 => 'Papel', 3 => 'Tesoura'];
$emojis = [1 => '🪨', 2 => '📄', 3 => '✂️'];
$gifs   = [
    1 => 'https://media.giphy.com/media/3o7TKSjRrfIPjeiVyM/giphy.gif', // rock
    2 => 'https://media.giphy.com/media/26FLdmIp6wJr91JAI/giphy.gif', // paper
    3 => 'https://media.giphy.com/media/3o6Mb4Dj6CCGKX6eKs/giphy.gif', // scissors
];

$resultado     = null;
$jogador_id    = null;
$computador_id = null;
$msg           = '';
$classe_res    = '';

function comparar(int $j, int $c): string {
    if ($j === $c) return 'empate';
    $vitorias = [1 => 3, 2 => 1, 3 => 2]; // Pedra bate Tesoura, Papel bate Pedra, Tesoura bate Papel
    return ($vitorias[$j] === $c) ? 'vitoria' : 'derrota';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jogada'])) {
    $jogador_id    = intval($_POST['jogada']);
    $computador_id = rand(1, 3);

    if (isset($opcoes[$jogador_id])) {
        $resultado  = comparar($jogador_id, $computador_id);
        switch ($resultado) {
            case 'vitoria':
                $msg = '🏆 Você Venceu!';
                $classe_res = 'vitoria';
                break;
            case 'derrota':
                $msg = '💀 Você Perdeu!';
                $classe_res = 'derrota';
                break;
            default:
                $msg = '🤝 Empate!';
                $classe_res = 'empate';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jo-Ken-Pô</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;900&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:      #0d0e1a;
    --surface: #14162a;
    --panel:   #1c1f38;
    --accent:  #7c3aed;
    --accent2: #a855f7;
    --win:     #22c55e;
    --lose:    #ef4444;
    --tie:     #f59e0b;
    --text:    #e2e8f0;
    --muted:   #64748b;
    --border:  #2d3158;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--bg);
    background-image:
      radial-gradient(ellipse at 30% 0%, #7c3aed22 0%, transparent 55%),
      radial-gradient(ellipse at 70% 100%, #a855f722 0%, transparent 55%);
    min-height: 100vh;
    font-family: 'Nunito', sans-serif;
    color: var(--text);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 32px 16px 64px;
  }

  /* HEADER */
  .titulo-jogo {
    font-family: 'Bebas Neue', cursive;
    font-size: clamp(3rem, 10vw, 6rem);
    letter-spacing: .12em;
    line-height: 1;
    text-align: center;
    background: linear-gradient(135deg, #a855f7, #7c3aed, #4f46e5);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 0 24px #7c3aed66);
    margin-bottom: 4px;
  }
  .sub {
    text-align: center;
    color: var(--muted);
    font-size: .85rem;
    letter-spacing: .15em;
    text-transform: uppercase;
    margin-bottom: 40px;
  }

  /* SCORE */
  .score-bar {
    display: flex;
    gap: 28px;
    margin-bottom: 36px;
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 50px;
    padding: 8px 28px;
    font-size: .8rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--muted);
    align-items: center;
  }
  .score-bar .s { font-family: 'Bebas Neue', cursive; font-size: 1.6rem; }
  .score-bar .s.w { color: var(--win); }
  .score-bar .s.l { color: var(--lose); }
  .score-bar .s.t { color: var(--tie); }
  .score-bar .divider { color: var(--border); font-size: 1.5rem; }

  /* ARENA */
  .arena {
    width: 100%;
    max-width: 640px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 32px;
    box-shadow: 0 24px 80px #00000066, inset 0 1px 0 #ffffff08;
  }

  .arena-top {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: stretch;
    min-height: 200px;
  }

  .fighter {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 24px 16px;
    gap: 10px;
  }
  .fighter.player { background: linear-gradient(135deg, #1e1b4b, #14162a); }
  .fighter.cpu    { background: linear-gradient(135deg, #14162a, #1e1b4b); }

  .fighter-label {
    font-size: .65rem;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: var(--muted);
  }

  .gif-wrap {
    width: 90px; height: 90px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid var(--border);
    background: #0d0e1a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.4rem;
    transition: border-color .3s;
  }
  .gif-wrap img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
  }
  .gif-wrap.player-win { border-color: var(--win); box-shadow: 0 0 20px #22c55e55; }
  .gif-wrap.cpu-win    { border-color: var(--lose); box-shadow: 0 0 20px #ef444455; }
  .gif-wrap.tie-both   { border-color: var(--tie); }

  .fighter-name {
    font-weight: 700;
    font-size: .9rem;
    color: var(--text);
  }

  .vs-col {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 8px;
  }
  .vs {
    font-family: 'Bebas Neue', cursive;
    font-size: 2.2rem;
    color: var(--border);
    letter-spacing: .1em;
  }

  /* RESULT BANNER */
  .result-banner {
    padding: 16px;
    text-align: center;
    font-family: 'Bebas Neue', cursive;
    font-size: 1.8rem;
    letter-spacing: .1em;
    border-top: 1px solid var(--border);
    animation: pop .4s cubic-bezier(.34,1.56,.64,1) both;
  }
  @keyframes pop {
    from { transform: scale(.7); opacity: 0; }
    to   { transform: scale(1);  opacity: 1; }
  }
  .result-banner.vitoria { color: var(--win); background: #22c55e0d; }
  .result-banner.derrota { color: var(--lose); background: #ef44440d; }
  .result-banner.empate  { color: var(--tie);  background: #f59e0b0d; }

  .detail-row {
    display: flex;
    justify-content: center;
    gap: 12px;
    padding: 10px 16px;
    font-size: .8rem;
    color: var(--muted);
    border-top: 1px solid var(--border);
    background: var(--panel);
    flex-wrap: wrap;
    gap: 8px;
  }
  .chip {
    background: #0d0e1a;
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 4px 14px;
    font-size: .78rem;
  }

  /* WAITING STATE */
  .waiting {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    gap: 10px;
    border-top: 1px solid var(--border);
    color: var(--muted);
    font-size: .9rem;
    background: var(--panel);
  }
  .waiting .dots span {
    display: inline-block;
    animation: blink 1.2s infinite;
    font-size: 1.5rem;
  }
  .waiting .dots span:nth-child(2) { animation-delay: .2s; }
  .waiting .dots span:nth-child(3) { animation-delay: .4s; }
  @keyframes blink { 0%,80%,100%{opacity:.2} 40%{opacity:1} }

  /* BUTTONS */
  .escolha-section {
    width: 100%;
    max-width: 640px;
    text-align: center;
  }
  .escolha-section h2 {
    font-family: 'Bebas Neue', cursive;
    font-size: 1.4rem;
    letter-spacing: .15em;
    color: var(--muted);
    margin-bottom: 16px;
  }

  .opcoes {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }

  .opcao-form { display: contents; }

  .btn-opcao {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    background: var(--panel);
    border: 2px solid var(--border);
    color: var(--text);
    font-family: 'Nunito', sans-serif;
    font-size: .85rem;
    font-weight: 700;
    padding: 20px 28px;
    border-radius: 16px;
    cursor: pointer;
    transition: border-color .2s, transform .15s, box-shadow .2s;
    min-width: 120px;
  }
  .btn-opcao:hover {
    border-color: var(--accent2);
    box-shadow: 0 0 24px #a855f733;
    transform: translateY(-4px);
  }
  .btn-opcao:active { transform: translateY(-1px); }
  .btn-opcao .icone { font-size: 2.4rem; }
  .btn-opcao.pedra:hover  { border-color: #f59e0b; box-shadow: 0 0 24px #f59e0b44; }
  .btn-opcao.papel:hover  { border-color: #3b82f6; box-shadow: 0 0 24px #3b82f644; }
  .btn-opcao.tesoura:hover { border-color: #ef4444; box-shadow: 0 0 24px #ef444444; }

  .btn-novo {
    background: linear-gradient(135deg, var(--accent2), var(--accent));
    color: #fff;
    border: none;
    font-family: 'Bebas Neue', cursive;
    font-size: 1.1rem;
    letter-spacing: .1em;
    padding: 12px 36px;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0 8px 32px #7c3aed44;
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
    display: inline-block;
    margin-top: 8px;
  }
  .btn-novo:hover { transform: translateY(-2px); box-shadow: 0 12px 40px #7c3aed66; }

  .rules {
    margin-top: 36px;
    max-width: 480px;
    text-align: center;
    font-size: .75rem;
    color: #3a3f60;
    line-height: 1.8;
  }
</style>
</head>
<body>

<div class="titulo-jogo">JO-KEN-PÔ</div>
<div class="sub">Pedra · Papel · Tesoura — vs Computador</div>

<!-- PLACAR (session simples via hidden fields acumulado no PHP não persiste,
     então usamos localStorage via JS para manter pontuação) -->
<div class="score-bar">
  <div><span class="l">V</span> <span class="s w" id="sc-v">0</span></div>
  <div class="divider">|</div>
  <div><span class="l">E</span> <span class="s t" id="sc-e">0</span></div>
  <div class="divider">|</div>
  <div><span class="l">D</span> <span class="s l" id="sc-d">0</span></div>
</div>

<!-- ARENA -->
<div class="arena">
  <div class="arena-top">
    <!-- PLAYER -->
    <div class="fighter player">
      <div class="fighter-label">Você</div>
      <div class="gif-wrap <?= $resultado === 'vitoria' ? 'player-win' : ($resultado === 'empate' ? 'tie-both' : ($resultado === 'derrota' ? 'cpu-win' : '')) ?>" id="gif-player">
        <?php if ($jogador_id && isset($gifs[$jogador_id])): ?>
          <img src="<?= $gifs[$jogador_id] ?>" alt="<?= $opcoes[$jogador_id] ?>">
        <?php else: ?>
          🤔
        <?php endif; ?>
      </div>
      <div class="fighter-name"><?= $jogador_id ? $emojis[$jogador_id] . ' ' . $opcoes[$jogador_id] : '???' ?></div>
    </div>
    <!-- VS -->
    <div class="vs-col"><div class="vs">VS</div></div>
    <!-- CPU -->
    <div class="fighter cpu">
      <div class="fighter-label">Computador</div>
      <div class="gif-wrap <?= $resultado === 'derrota' ? 'player-win' : ($resultado === 'empate' ? 'tie-both' : ($resultado === 'vitoria' ? 'cpu-win' : '')) ?>" id="gif-cpu">
        <?php if ($computador_id && isset($gifs[$computador_id])): ?>
          <img src="<?= $gifs[$computador_id] ?>" alt="<?= $opcoes[$computador_id] ?>">
        <?php else: ?>
          🤖
        <?php endif; ?>
      </div>
      <div class="fighter-name"><?= $computador_id ? $emojis[$computador_id] . ' ' . $opcoes[$computador_id] : '???' ?></div>
    </div>
  </div>

  <?php if ($resultado): ?>
    <div class="result-banner <?= $classe_res ?>"><?= $msg ?></div>
    <div class="detail-row">
      <span class="chip">Você: <?= $opcoes[$jogador_id] ?></span>
      <span>⚡</span>
      <span class="chip">CPU: <?= $opcoes[$computador_id] ?></span>
    </div>
  <?php else: ?>
    <div class="waiting">
      <div class="dots"><span>✊</span><span>🖐</span><span>✌️</span></div>
      <span>Escolha sua jogada abaixo!</span>
    </div>
  <?php endif; ?>
</div>

<!-- BOTÕES DE ESCOLHA -->
<div class="escolha-section">
  <?php if ($resultado): ?>
    <h2>Jogar Novamente?</h2>
  <?php else: ?>
    <h2>Escolha sua Jogada</h2>
  <?php endif; ?>

  <div class="opcoes">
    <!-- Pedra -->
    <form method="POST" class="opcao-form">
      <input type="hidden" name="jogada" value="1">
      <button type="submit" class="btn-opcao pedra">
        <span class="icone">🪨</span>
        <span>Pedra</span>
      </button>
    </form>
    <!-- Papel -->
    <form method="POST" class="opcao-form">
      <input type="hidden" name="jogada" value="2">
      <button type="submit" class="btn-opcao papel">
        <span class="icone">📄</span>
        <span>Papel</span>
      </button>
    </form>
    <!-- Tesoura -->
    <form method="POST" class="opcao-form">
      <input type="hidden" name="jogada" value="3">
      <button type="submit" class="btn-opcao tesoura">
        <span class="icone">✂️</span>
        <span>Tesoura</span>
      </button>
    </form>
  </div>

  <?php if ($resultado): ?>
    <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn-novo">↺ Reiniciar Placar</a>
  <?php endif; ?>
</div>

<div class="rules">
  🪨 Pedra quebra Tesoura &nbsp;·&nbsp; 📄 Papel cobre Pedra &nbsp;·&nbsp; ✂️ Tesoura corta Papel
</div>

<script>
// Placar via localStorage
const key = 'jkp_score';
let sc = JSON.parse(localStorage.getItem(key) || '{"v":0,"e":0,"d":0}');

// resultado vindo do PHP
const res = '<?= $resultado ?? '' ?>';
if (res === 'vitoria') sc.v++;
else if (res === 'empate') sc.e++;
else if (res === 'derrota') sc.d++;
if (res) localStorage.setItem(key, JSON.stringify(sc));

// Resetar se clicou em "Reiniciar"
document.querySelector('.btn-novo')?.addEventListener('click', () => {
  localStorage.removeItem(key);
});

document.getElementById('sc-v').textContent = sc.v;
document.getElementById('sc-e').textContent = sc.e;
document.getElementById('sc-d').textContent = sc.d;
</script>
</body>
</html>