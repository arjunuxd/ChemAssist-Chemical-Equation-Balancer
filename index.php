<?php
// ============================================================
//  ChemAssist — Chemical Equation Balancer
//  index.php  |  Single-page application
// ============================================================

require 'db.php';

$result      = null;
$error       = null;
$user_input  = '';
$searched    = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['equation'])) {

    // 1. Sanitise raw input
    $raw        = trim($_POST['equation']);
    $user_input = $raw;

    // 2. Normalise: strip ALL whitespace, uppercase
    $normalised = strtoupper(preg_replace('/\s+/', '', $raw));

    if ($normalised === '') {
        $error = 'Please enter a chemical equation before searching.';
    } else {
        $searched = true;

        // 3. Escape for MySQLi
        $safe = mysqli_real_escape_string($conn, $normalised);

        // 4. Query — match normalised stored value
        $sql = "SELECT balanced_equation, reaction_type, description
                FROM   equations
                WHERE  UPPER(REPLACE(input_equation,' ','')) = '$safe'
                LIMIT  1";

        $query = mysqli_query($conn, $sql);

        if ($query && mysqli_num_rows($query) > 0) {
            $result = mysqli_fetch_assoc($query);
        } else {
            $error = 'not_found';
        }
    }
}

// Fetch all stored equations for the browse table
$all_sql  = "SELECT input_equation, balanced_equation, reaction_type FROM equations ORDER BY reaction_type, id";
$all_rows = mysqli_query($conn, $all_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChemAssist — Chemical Equation Balancer</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>

<!-- ─── Animated background atoms ─────────────────────────── -->
<div class="bg-grid" aria-hidden="true"></div>
<div class="floating-atoms" aria-hidden="true">
    <span>H₂O</span><span>CO₂</span><span>NH₃</span>
    <span>O₂</span><span>NaCl</span><span>CH₄</span>
    <span>H₂SO₄</span><span>Fe₂O₃</span>
</div>

<!-- ─── Header ────────────────────────────────────────────── -->
<header class="site-header">
    <div class="header-inner">
        <div class="logo">
            <div class="logo-icon">⚗</div>
            <div class="logo-text">
                <span class="logo-main">ChemAssist</span>
                <span class="logo-sub">Chemical Equation Balancer</span>
            </div>
        </div>
        <nav class="header-nav">
            <a href="#balancer">Balancer</a>
            <a href="#browse">Browse DB</a>
            <a href="#guide">Guide</a>
        </nav>
    </div>
</header>

<!-- ─── Hero ──────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-label">MCA Mini Project · v1.0</div>
    <h1 class="hero-title">
        Balance Any<br>
        <em>Chemical Equation</em><br>
        Instantly
    </h1>
    <p class="hero-desc">
        Enter an unbalanced equation in standard notation.<br>
        ChemAssist looks it up, returns the balanced form, and classifies the reaction type.
    </p>
    <a href="#balancer" class="hero-cta">Start Balancing ↓</a>
</section>

<!-- ─── Balancer Card ─────────────────────────────────────── -->
<main class="main-wrap" id="balancer">

    <div class="card balancer-card">
        <div class="card-header">
            <h2>Equation Balancer</h2>
            <p>Type your unbalanced equation using element symbols and numbers.</p>
        </div>

        <form method="POST" action="#balancer" class="eq-form" autocomplete="off">
            <div class="input-group">
                <label for="equation" class="input-label">Chemical Equation</label>
                <div class="input-row">
                    <input
                        type="text"
                        id="equation"
                        name="equation"
                        class="eq-input<?= $error && $error !== 'not_found' ? ' input-error' : '' ?>"
                        placeholder="e.g.  H2 + O2   or   CH4 + O2"
                        value="<?= htmlspecialchars($user_input) ?>"
                        spellcheck="false"
                        required
                    >
                    <button type="submit" class="btn-balance">
                        <span class="btn-icon">⚖</span>
                        Balance
                    </button>
                </div>
                <div class="input-hint">
                    Separate elements with + • Coefficients like H2, O2, Na2SO4
                    • Spaces are ignored
                </div>
            </div>
        </form>

        <!-- ── Result Panel ──────────────────────────────── -->
        <?php if ($searched): ?>
        <div class="result-panel <?= $result ? 'result-success' : 'result-fail' ?>">

            <?php if ($result): ?>
            <!-- Found -->
            <div class="result-header">
                <div class="result-badge badge-<?= strtolower(str_replace(' ', '-', $result['reaction_type'])) ?>">
                    <?= htmlspecialchars($result['reaction_type']) ?>
                </div>
                <div class="result-tag">✔ Match Found</div>
            </div>

            <div class="eq-display">
                <div class="eq-label">Balanced Equation</div>
                <div class="eq-value"><?= htmlspecialchars($result['balanced_equation']) ?></div>
            </div>

            <?php if (!empty($result['description'])): ?>
            <div class="eq-description">
                <span class="desc-icon">ℹ</span>
                <?= htmlspecialchars($result['description']) ?>
            </div>
            <?php endif; ?>

            <div class="result-meta">
                <div class="meta-item">
                    <span class="meta-key">You entered</span>
                    <span class="meta-val mono"><?= htmlspecialchars($user_input) ?></span>
                </div>
                <div class="meta-item">
                    <span class="meta-key">Reaction class</span>
                    <span class="meta-val"><?= htmlspecialchars($result['reaction_type']) ?></span>
                </div>
            </div>

            <?php else: ?>
            <!-- Not Found -->
            <div class="not-found-wrap">
                <div class="not-found-icon">🔬</div>
                <h3>Equation Not Found</h3>
                <p>
                    <strong><?= htmlspecialchars($user_input) ?></strong> was not found in the database.
                </p>
                <ul class="tips-list">
                    <li>Use standard element symbols: <code>H2</code>, <code>O2</code>, <code>Fe2O3</code></li>
                    <li>Separate reactants with <code>+</code> (spaces are fine)</li>
                    <li>Check spelling — <code>Mg</code> not <code>MG</code></li>
                    <li>Browse the table below to find available equations</li>
                </ul>
            </div>
            <?php endif; ?>

        </div>
        <?php endif; ?>

        <?php if ($error && $error !== 'not_found'): ?>
        <div class="form-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

    </div><!-- /balancer-card -->

    <!-- ─── Quick Examples ────────────────────────────────── -->
    <div class="examples-strip" id="guide">
        <div class="examples-label">Try these examples →</div>
        <div class="example-chips">
            <?php
            $examples = [
                'H2 + O2', 'CH4 + O2', 'N2 + H2',
                'NaOH + HCl', 'Fe + CuSO4', 'CaCO3',
                'Zn + HCl', 'C3H8 + O2', 'KClO3',
            ];
            foreach ($examples as $ex): ?>
            <button class="chip" onclick="fillExample('<?= $ex ?>')"><?= $ex ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ─── Stats Row ─────────────────────────────────────── -->
    <?php
    $count_q   = mysqli_query($conn, "SELECT COUNT(*) AS c FROM equations");
    $total     = mysqli_fetch_assoc($count_q)['c'] ?? 0;
    $type_q    = mysqli_query($conn, "SELECT COUNT(DISTINCT reaction_type) AS c FROM equations");
    $types     = mysqli_fetch_assoc($type_q)['c'] ?? 0;
    ?>
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-label">Equations in DB</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $types ?></div>
            <div class="stat-label">Reaction Types</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">5</div>
            <div class="stat-label">Major Categories</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">∞</div>
            <div class="stat-label">Learning Potential</div>
        </div>
    </div>

    <!-- ─── Browse Database ───────────────────────────────── -->
    <div class="card browse-card" id="browse">
        <div class="card-header">
            <h2>Browse Equation Database</h2>
            <p>All <?= $total ?> equations currently stored — filter by typing below.</p>
        </div>

        <div class="table-controls">
            <input type="text" id="tableSearch" class="table-filter" placeholder="🔍  Filter equations, types…">
            <div class="filter-chips">
                <button class="fchip active" onclick="filterType('all', this)">All</button>
                <button class="fchip" onclick="filterType('synthesis', this)">Synthesis</button>
                <button class="fchip" onclick="filterType('decomposition', this)">Decomposition</button>
                <button class="fchip" onclick="filterType('single displacement', this)">Single Disp.</button>
                <button class="fchip" onclick="filterType('double displacement', this)">Double Disp.</button>
                <button class="fchip" onclick="filterType('combustion', this)">Combustion</button>
                <button class="fchip" onclick="filterType('neutralization', this)">Neutralization</button>
                <button class="fchip" onclick="filterType('redox', this)">Redox</button>
            </div>
        </div>

        <div class="table-wrap">
            <table class="eq-table" id="eqTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Input (Search Key)</th>
                        <th>Balanced Equation</th>
                        <th>Reaction Type</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $n = 0;
                if ($all_rows && mysqli_num_rows($all_rows) > 0):
                    while ($row = mysqli_fetch_assoc($all_rows)):
                        $n++;
                        $type_slug = strtolower($row['reaction_type']);
                ?>
                    <tr data-type="<?= htmlspecialchars($type_slug) ?>" onclick="fillExample('<?= htmlspecialchars($row['input_equation']) ?>')">
                        <td class="td-num"><?= $n ?></td>
                        <td class="td-input mono"><?= htmlspecialchars($row['input_equation']) ?></td>
                        <td class="td-balanced"><?= htmlspecialchars($row['balanced_equation']) ?></td>
                        <td class="td-type">
                            <span class="badge-sm badge-<?= strtolower(str_replace(' ', '-', $row['reaction_type'])) ?>">
                                <?= htmlspecialchars($row['reaction_type']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--muted)">No equations found. Run chemistry.sql first.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <span id="visibleCount"><?= $n ?></span> of <?= $total ?> equations shown
            · Click any row to load it into the balancer
        </div>
    </div><!-- /browse-card -->

</main>

<!-- ─── Footer ────────────────────────────────────────────── -->
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-logo">⚗ ChemAssist</div>
        <p>MCA Mini Project · Built with PHP, MySQL, HTML &amp; CSS</p>
        <p class="footer-stack">
            <span>PHP 8</span><span>MySQLi</span><span>MySQL 8</span><span>XAMPP</span>
        </p>
    </div>
</footer>

<!-- ─── Scripts ───────────────────────────────────────────── -->
<script>
// Fill the balancer input from example chips / table rows
function fillExample(eq) {
    document.getElementById('equation').value = eq;
    document.getElementById('equation').focus();
    document.getElementById('balancer').scrollIntoView({ behavior: 'smooth' });
}

// Live table filter (text search)
document.getElementById('tableSearch').addEventListener('input', function () {
    applyFilters();
});

// Type filter chips
function filterType(type, btn) {
    document.querySelectorAll('.fchip').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    window._activeType = type;
    applyFilters();
}
window._activeType = 'all';

function applyFilters() {
    const search  = document.getElementById('tableSearch').value.toLowerCase();
    const type    = window._activeType;
    const rows    = document.querySelectorAll('#eqTable tbody tr');
    let visible   = 0;

    rows.forEach(row => {
        const rowType = row.dataset.type || '';
        const text    = row.textContent.toLowerCase();
        const matchT  = (type === 'all') || rowType.includes(type);
        const matchS  = text.includes(search);

        if (matchT && matchS) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('visibleCount').textContent = visible;
}

// Smooth anchor scroll for nav
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
});
</script>

</body>
</html>