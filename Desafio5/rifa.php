<?php
$campanha = '';
$premio = '';
$valor = '';
$quantidade = '';
$bilhetes = [];
$gerado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campanha   = htmlspecialchars(trim($_POST['campanha'] ?? ''));
    $premio     = htmlspecialchars(trim($_POST['premio'] ?? ''));
    $valor      = htmlspecialchars(trim($_POST['valor'] ?? ''));
    $quantidade = intval($_POST['quantidade'] ?? 0);

    if ($quantidade > 0 && $quantidade <= 1000) {
        for ($i = 1; $i <= $quantidade; $i++) {
            $bilhetes[] = str_pad($i, 3, "0", STR_PAD_LEFT);
        }
        $gerado = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gerador de Rifas</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --gold:    #c9933a;
    --gold-lt: #e8b55a;
    --dark:    #1a1208;
    --cream:   #f7f0e1;
    --red:     #9b2020;
    --ink:     #2c1d0b;
    --border:  #c9933a55;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--dark);
    background-image:
      radial-gradient(ellipse at 20% 10%, #3b220666 0%, transparent 60%),
      radial-gradient(ellipse at 80% 90%, #6b1a0044 0%, transparent 60%),
      url("data:image/svg+xml,%3Csvg width='60' height='60' xmlns='http://www.w3.org/2000/svg'%3E%3Crect width='60' height='60' fill='none'/%3E%3Ccircle cx='30' cy='30' r='1' fill='%23c9933a18'/%3E%3C/svg%3E");
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
    color: var(--cream);
    padding: 40px 20px 80px;
  }

  .page-header {
    text-align: center;
    margin-bottom: 48px;
  }
  .page-header .badge {
    display: inline-block;
    border: 1px solid var(--gold);
    color: var(--gold);
    font-size: .7rem;
    letter-spacing: .25em;
    text-transform: uppercase;
    padding: 4px 16px;
    border-radius: 2px;
    margin-bottom: 14px;
  }
  .page-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.4rem, 6vw, 4rem);
    font-weight: 900;
    line-height: 1;
    background: linear-gradient(135deg, var(--gold-lt), var(--gold), #7a4e10);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .page-header p {
    margin-top: 10px;
    color: #a08860;
    font-size: .95rem;
    font-weight: 300;
  }

  /* FORM CARD */
  .form-card {
    max-width: 640px;
    margin: 0 auto 60px;
    background: linear-gradient(145deg, #231708, #1a1208);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 24px 80px #00000088, inset 0 1px 0 #c9933a33;
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }
  .form-grid .full { grid-column: 1 / -1; }

  label {
    display: block;
    font-size: .75rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 6px;
    font-weight: 500;
  }

  input, select {
    width: 100%;
    background: #0e0906;
    border: 1px solid #3d2a0f;
    color: var(--cream);
    font-family: 'DM Sans', sans-serif;
    font-size: .95rem;
    padding: 12px 16px;
    border-radius: 8px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  input:focus, select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px #c9933a22;
  }
  input::placeholder { color: #4a3520; }

  .btn-gerar {
    margin-top: 28px;
    width: 100%;
    background: linear-gradient(135deg, var(--gold-lt), var(--gold));
    color: var(--dark);
    border: none;
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: .05em;
    padding: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: opacity .2s, transform .1s;
  }
  .btn-gerar:hover { opacity: .9; transform: translateY(-1px); }
  .btn-gerar:active { transform: translateY(0); }

  .error {
    background: #3b000022;
    border: 1px solid #9b2020;
    color: #f08080;
    padding: 12px 16px;
    border-radius: 8px;
    margin-top: 16px;
    font-size: .9rem;
  }

  /* ===== RIFA SECTION ===== */
  .rifa-section { max-width: 960px; margin: 0 auto; }

  .rifa-header {
    text-align: center;
    margin-bottom: 36px;
    padding-bottom: 24px;
    border-bottom: 1px solid var(--border);
  }
  .rifa-header .titulo {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 3rem);
    font-weight: 900;
    background: linear-gradient(135deg, var(--gold-lt), var(--gold));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1.1;
    margin-bottom: 8px;
  }
  .rifa-header .premio-label {
    font-size: .75rem;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: #a08860;
    margin-bottom: 4px;
  }
  .rifa-header .premio-nome {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    color: var(--cream);
  }
  .rifa-header .valor-info {
    display: inline-block;
    margin-top: 12px;
    background: var(--red);
    color: #fff;
    font-size: .85rem;
    font-weight: 500;
    padding: 5px 18px;
    border-radius: 20px;
    letter-spacing: .04em;
  }

  .stats-bar {
    display: flex;
    justify-content: center;
    gap: 32px;
    margin-bottom: 32px;
    flex-wrap: wrap;
  }
  .stat { text-align: center; }
  .stat .n { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--gold); font-weight: 700; }
  .stat .l { font-size: .7rem; letter-spacing: .15em; text-transform: uppercase; color: #7a6040; }

  /* BILHETES GRID */
  .bilhetes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 14px;
    margin-bottom: 40px;
  }

  .bilhete {
    position: relative;
    background: linear-gradient(145deg, #f7f0e1, #e8dcc8);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 16px #00000055, 0 1px 0 #c9933a44;
    animation: fadeUp .4s ease both;
    border: 1px solid #c9933a66;
  }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .bilhete-stub {
    width: 28px;
    background: var(--red);
    position: absolute;
    left: 0; top: 0; bottom: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .bilhete-stub span {
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    font-size: .55rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #ffdddd;
    font-weight: 500;
  }

  .bilhete-body {
    padding: 10px 10px 10px 36px;
  }
  .bilhete-campaign {
    font-size: .58rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #9b7830;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .bilhete-num {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 900;
    color: var(--ink);
    line-height: 1;
    letter-spacing: .04em;
  }
  .bilhete-valor {
    font-size: .65rem;
    color: var(--red);
    font-weight: 500;
    margin-top: 4px;
  }
  /* dashed separation line */
  .bilhete::after {
    content: '';
    position: absolute;
    left: 28px; top: 0; bottom: 0;
    width: 1px;
    background: repeating-linear-gradient(to bottom, var(--red) 0, var(--red) 4px, transparent 4px, transparent 8px);
    opacity: .35;
  }

  /* PRINT BUTTON */
  .print-bar {
    text-align: center;
    margin-top: 24px;
  }
  .btn-print {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, var(--gold-lt), var(--gold));
    color: var(--dark);
    border: none;
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 700;
    padding: 14px 36px;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0 8px 32px #c9933a44;
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
  }
  .btn-print:hover { transform: translateY(-2px); box-shadow: 0 12px 40px #c9933a66; }
  .btn-print svg { width: 20px; height: 20px; }

  /* PRINT STYLES */
  @media print {
    body { background: #fff; color: #000; padding: 10px; }
    .form-card, .print-bar, .page-header, .stats-bar { display: none !important; }
    .rifa-header { color: #000; border-color: #999; }
    .rifa-header .titulo { -webkit-text-fill-color: #5a3800; }
    .bilhete { box-shadow: none; border: 1px solid #bbb; break-inside: avoid; }
    .bilhetes-grid { grid-template-columns: repeat(5, 1fr); gap: 8px; }
  }
</style>
</head>
<body>

<header class="page-header">
  <div class="badge">✦ Sistema de Rifas ✦</div>
  <h1>Gerador de Bilhetes</h1>
  <p>Crie sua rifa numerada em segundos</p>
</header>

<div class="form-card">
  <form method="POST" action="">
    <div class="form-grid">
      <div class="full">
        <label for="campanha">🏆 Nome da Campanha / Rifa</label>
        <input type="text" id="campanha" name="campanha" placeholder="Ex: Rifa Beneficente 2025" required value="<?= $campanha ?>">
      </div>
      <div class="full">
        <label for="premio">🎁 Prêmio(s) a Ser(em) Rifado(s)</label>
        <input type="text" id="premio" name="premio" placeholder="Ex: TV 55&quot;, Notebook, Moto 0km" required value="<?= $premio ?>">
      </div>
      <div>
        <label for="valor">💰 Valor do Bilhete (R$)</label>
        <input type="text" id="valor" name="valor" placeholder="Ex: 10,00" required value="<?= $valor ?>">
      </div>
      <div>
        <label for="quantidade">🎟️ Quantidade de Bilhetes</label>
        <input type="number" id="quantidade" name="quantidade" min="1" max="1000" placeholder="Ex: 100" required value="<?= $quantidade ?>">
      </div>
    </div>
    <button type="submit" class="btn-gerar">✦ Gerar Bilhetes ✦</button>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($quantidade <= 0 || $quantidade > 1000)): ?>
      <div class="error">⚠️ Informe uma quantidade entre 1 e 1000 bilhetes.</div>
    <?php endif; ?>
  </form>
</div>

<?php if ($gerado): ?>
<section class="rifa-section" id="bilhetes">

  <div class="rifa-header">
    <div class="titulo"><?= $campanha ?></div>
    <div class="premio-label">Prêmio</div>
    <div class="premio-nome"><?= $premio ?></div>
    <span class="valor-info">Valor do bilhete: R$ <?= $valor ?></span>
  </div>

  <div class="stats-bar">
    <div class="stat"><div class="n"><?= $quantidade ?></div><div class="l">Bilhetes</div></div>
    <div class="stat"><div class="n">001</div><div class="l">Início</div></div>
    <div class="stat"><div class="n"><?= str_pad($quantidade, 3, "0", STR_PAD_LEFT) ?></div><div class="l">Fim</div></div>
  </div>

  <div class="bilhetes-grid">
    <?php foreach ($bilhetes as $num): ?>
    <div class="bilhete" style="animation-delay: <?= (intval($num) * 0.008) ?>s">
      <div class="bilhete-stub"><span>Sorteio</span></div>
      <div class="bilhete-body">
        <div class="bilhete-campaign"><?= mb_strimwidth($campanha, 0, 20, '…') ?></div>
        <div class="bilhete-num"><?= $num ?></div>
        <div class="bilhete-valor">R$ <?= $valor ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="print-bar">
    <button class="btn-print" onclick="window.print()">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>
      </svg>
      Imprimir Bilhetes
    </button>
  </div>

</section>
<?php endif; ?>

</body>
</html>