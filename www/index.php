<?php
$host = 'db';
$db   = 'dev';
$user = 'dev';
$pass = 'dev';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('<p style="color:red">Błąd połączenia: ' . $conn->connect_error . '</p>');
}

// =============================================
// TUTAJ WPISUJ SWOJE ZAPYTANIA SQL
// =============================================

$queries = [

    "SELECT 'Witaj w SQL Playground!' AS wiadomosc",

];

// =============================================

?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>SQL Playground</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: #1e1e2e; color: #cdd6f4; padding: 2rem; display: grid; grid-template-columns: 1fr 380px; gap: 2rem; min-height: 100vh; }
  h1 { color: #cba6f7; font-size: 1.4rem; margin-bottom: 1.5rem; grid-column: 1/-1; }
  h2 { font-size: 1rem; color: #89b4fa; margin-bottom: 1rem; }
  h3 { font-size: 0.8rem; color: #6c7086; text-transform: uppercase; letter-spacing: 0.08em; margin: 1.2rem 0 0.5rem; }

  /* ── WYNIKI ── */
  .main { min-width: 0; }
  .block { margin-bottom: 1.5rem; border: 1px solid #313244; border-radius: 8px; overflow: hidden; }
  .query-box { background: #181825; padding: 0.8rem 1rem; font-family: 'Consolas', monospace; font-size: 0.88rem; color: #89b4fa; white-space: pre-wrap; border-bottom: 1px solid #313244; }
  .query-box span { color: #6c7086; font-size: 0.72rem; display: block; margin-bottom: 0.3rem; }
  .result { padding: 0.8rem 1rem; background: #1e1e2e; }
  .ok  { color: #a6e3a1; font-family: monospace; }
  .err { color: #f38ba8; font-family: monospace; }
  table { border-collapse: collapse; width: 100%; font-size: 0.85rem; }
  th { background: #313244; color: #cba6f7; padding: 0.35rem 0.7rem; text-align: left; border-bottom: 2px solid #45475a; }
  td { padding: 0.35rem 0.7rem; border-bottom: 1px solid #2a2a3e; font-family: monospace; }
  tr:hover td { background: #252535; }
  .empty { color: #6c7086; font-style: italic; }

  /* ── SIDEBAR ── */
  .sidebar { font-size: 0.82rem; }
  .sidebar-inner { position: sticky; top: 1rem; display: flex; flex-direction: column; gap: 1.5rem; }
  .card { background: #181825; border: 1px solid #313244; border-radius: 8px; padding: 1rem; }

  /* cheatsheet */
  code { display: block; background: #1e1e2e; border-left: 3px solid #45475a; padding: 0.3rem 0.6rem; margin-bottom: 0.35rem; font-family: 'Consolas', monospace; font-size: 0.8rem; color: #cdd6f4; border-radius: 0 4px 4px 0; cursor: pointer; transition: border-color 0.15s, color 0.15s; white-space: pre; }
  code:hover { border-color: #cba6f7; color: #cba6f7; }
  .kw { color: #cba6f7; }
  .val { color: #a6e3a1; }
  .cm { color: #6c7086; }

  /* wyzwania */
  .challenge { background: #1e1e2e; border: 1px solid #313244; border-radius: 6px; padding: 0.7rem 0.8rem; margin-bottom: 0.5rem; cursor: pointer; transition: border-color 0.15s; }
  .challenge:hover { border-color: #89b4fa; }
  .challenge .lvl { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.25rem; }
  .lvl-easy { color: #a6e3a1; }
  .lvl-med  { color: #f9e2af; }
  .lvl-hard { color: #f38ba8; }
  .challenge p { color: #cdd6f4; line-height: 1.4; font-size: 0.82rem; }
  .hint { font-size: 0.75rem; color: #6c7086; margin-top: 0.3rem; display: none; }
  .challenge:hover .hint { display: block; }

  /* tabs */
  .tabs { display: flex; gap: 0.4rem; margin-bottom: 1rem; flex-wrap: wrap; }
  .tab { padding: 0.3rem 0.8rem; border-radius: 20px; border: 1px solid #45475a; font-size: 0.78rem; cursor: pointer; background: transparent; color: #6c7086; transition: all 0.15s; }
  .tab.active, .tab:hover { background: #313244; color: #cdd6f4; border-color: #cba6f7; }
</style>
</head>
<body>

<h1>🔵 SQL Playground</h1>

<!-- ── WYNIKI ── -->
<div class="main">
  <h2>Wyniki zapytań</h2>
  <?php foreach ($queries as $i => $sql):
      $sql = trim($sql);
      $res = $conn->query($sql);
  ?>
  <div class="block">
    <div class="query-box"><span>Zapytanie <?= $i + 1 ?>:</span><?= htmlspecialchars($sql) ?></div>
    <div class="result">
      <?php if ($res === false): ?>
        <span class="err">❌ <?= htmlspecialchars($conn->error) ?></span>
      <?php elseif ($res === true): ?>
        <span class="ok">✅ OK — zmieniono wierszy: <?= $conn->affected_rows ?></span>
      <?php else:
          $cols = $res->fetch_fields();
          $rows = $res->fetch_all(MYSQLI_ASSOC);
      ?>
        <table>
          <thead><tr><?php foreach ($cols as $c): ?><th><?= htmlspecialchars($c->name) ?></th><?php endforeach; ?></tr></thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="<?= count($cols) ?>" class="empty">Brak wyników</td></tr>
            <?php else: ?>
              <?php foreach ($rows as $row): ?>
                <tr><?php foreach ($row as $val): ?><td><?= htmlspecialchars((string)$val) ?></td><?php endforeach; ?></tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- ── SIDEBAR ── -->
<div class="sidebar">
  <div class="sidebar-inner">

    <!-- CHEATSHEET -->
    <div class="card">
      <h2>📋 Cheatsheet</h2>
      <div class="tabs">
        <button class="tab active" onclick="showTab('ddl',this)">DDL</button>
        <button class="tab" onclick="showTab('dml',this)">DML</button>
        <button class="tab" onclick="showTab('sel',this)">SELECT</button>
        <button class="tab" onclick="showTab('rel',this)">JOIN</button>
      </div>

      <div id="tab-ddl">
        <h3>Tabele</h3>
        <code onclick="copy(this)"><span class="kw">CREATE TABLE</span> nazwa (
  id <span class="kw">INT AUTO_INCREMENT PRIMARY KEY</span>,
  pole <span class="kw">VARCHAR</span>(<span class="val">100</span>)
);</code>
        <code onclick="copy(this)"><span class="kw">DROP TABLE</span> nazwa;</code>
        <code onclick="copy(this)"><span class="kw">ALTER TABLE</span> nazwa
  <span class="kw">ADD COLUMN</span> pole <span class="kw">INT</span>;</code>
        <code onclick="copy(this)"><span class="kw">ALTER TABLE</span> nazwa
  <span class="kw">DROP COLUMN</span> pole;</code>
        <h3>Klucze obce</h3>
        <code onclick="copy(this)">user_id <span class="kw">INT</span>,
<span class="kw">FOREIGN KEY</span> (user_id)
  <span class="kw">REFERENCES</span> users(id)
  <span class="kw">ON DELETE CASCADE</span></code>
      </div>

      <div id="tab-dml" style="display:none">
        <h3>Wstawianie</h3>
        <code onclick="copy(this)"><span class="kw">INSERT INTO</span> users (name, email)
<span class="kw">VALUES</span> (<span class="val">'Jan'</span>, <span class="val">'j@x.pl'</span>);</code>
        <h3>Aktualizacja</h3>
        <code onclick="copy(this)"><span class="kw">UPDATE</span> users
<span class="kw">SET</span> name = <span class="val">'Nowak'</span>
<span class="kw">WHERE</span> id = <span class="val">1</span>;</code>
        <h3>Usuwanie</h3>
        <code onclick="copy(this)"><span class="kw">DELETE FROM</span> users
<span class="kw">WHERE</span> id = <span class="val">1</span>;</code>
        <code onclick="copy(this)"><span class="kw">TRUNCATE TABLE</span> users; <span class="cm">-- usuwa wszystko</span></code>
      </div>

      <div id="tab-sel" style="display:none">
        <h3>Podstawowe</h3>
        <code onclick="copy(this)"><span class="kw">SELECT</span> * <span class="kw">FROM</span> users;</code>
        <code onclick="copy(this)"><span class="kw">SELECT</span> name, email <span class="kw">FROM</span> users
<span class="kw">WHERE</span> id = <span class="val">1</span>;</code>
        <h3>Filtrowanie</h3>
        <code onclick="copy(this)"><span class="kw">WHERE</span> age > <span class="val">18</span> <span class="kw">AND</span> active = <span class="val">1</span></code>
        <code onclick="copy(this)"><span class="kw">WHERE</span> name <span class="kw">LIKE</span> <span class="val">'Jan%'</span></code>
        <code onclick="copy(this)"><span class="kw">WHERE</span> id <span class="kw">IN</span> (<span class="val">1</span>, <span class="val">2</span>, <span class="val">5</span>)</code>
        <h3>Sortowanie / limit</h3>
        <code onclick="copy(this)"><span class="kw">ORDER BY</span> name <span class="kw">ASC</span>
<span class="kw">LIMIT</span> <span class="val">10</span> <span class="kw">OFFSET</span> <span class="val">0</span></code>
        <h3>Agregacje</h3>
        <code onclick="copy(this)"><span class="kw">SELECT</span> COUNT(*), AVG(price),
  MAX(price), MIN(price)
<span class="kw">FROM</span> products;</code>
        <code onclick="copy(this)"><span class="kw">GROUP BY</span> category
<span class="kw">HAVING</span> COUNT(*) > <span class="val">1</span></code>
      </div>

      <div id="tab-rel" style="display:none">
        <h3>INNER JOIN</h3>
        <code onclick="copy(this)"><span class="kw">SELECT</span> u.name, o.total
<span class="kw">FROM</span> users u
<span class="kw">INNER JOIN</span> orders o
  <span class="kw">ON</span> o.user_id = u.id;</code>
        <h3>LEFT JOIN</h3>
        <code onclick="copy(this)"><span class="kw">SELECT</span> u.name, o.total
<span class="kw">FROM</span> users u
<span class="kw">LEFT JOIN</span> orders o
  <span class="kw">ON</span> o.user_id = u.id;</code>
        <h3>Wiele tabel</h3>
        <code onclick="copy(this)"><span class="kw">SELECT</span> u.name, p.title, c.body
<span class="kw">FROM</span> comments c
<span class="kw">JOIN</span> users u <span class="kw">ON</span> c.user_id = u.id
<span class="kw">JOIN</span> posts p <span class="kw">ON</span> c.post_id = p.id;</code>
        <h3>Subquery</h3>
        <code onclick="copy(this)"><span class="kw">SELECT</span> * <span class="kw">FROM</span> users
<span class="kw">WHERE</span> id <span class="kw">IN</span> (
  <span class="kw">SELECT</span> user_id <span class="kw">FROM</span> orders
  <span class="kw">WHERE</span> total > <span class="val">100</span>
);</code>
      </div>
    </div>

    <!-- WYZWANIA -->
    <div class="card">
      <h2>🎯 Wyzwania</h2>

      <h3>🟢 Podstawy</h3>

      <div class="challenge">
        <div class="lvl lvl-easy">Łatwe #1</div>
        <p>Stwórz tabelę <strong>products</strong> z polami: id, name, price (dziesiętny), stock (liczba całkowita).</p>
        <div class="hint">💡 Użyj: DECIMAL(10,2) dla ceny, INT dla stanu magazynowego</div>
      </div>

      <div class="challenge">
        <div class="lvl lvl-easy">Łatwe #2</div>
        <p>Wstaw 5 produktów do tabeli products, następnie pobierz tylko te, których cena jest wyższa niż 50.</p>
        <div class="hint">💡 Użyj: INSERT INTO ... VALUES (...), (...) i WHERE price > 50</div>
      </div>

      <div class="challenge">
        <div class="lvl lvl-easy">Łatwe #3</div>
        <p>Pobierz wszystkie produkty posortowane od najdroższego, pokaż tylko 3 pierwsze.</p>
        <div class="hint">💡 Użyj: ORDER BY price DESC LIMIT 3</div>
      </div>

      <h3>🟡 Relacje (JOIN)</h3>

      <div class="challenge">
        <div class="lvl lvl-med">Średnie #1</div>
        <p>Stwórz tabele <strong>users</strong> i <strong>orders</strong>. Zamówienie należy do użytkownika. Pobierz imię każdego użytkownika razem z jego zamówieniami.</p>
        <div class="hint">💡 FOREIGN KEY (user_id) REFERENCES users(id), potem INNER JOIN</div>
      </div>

      <div class="challenge">
        <div class="lvl lvl-med">Średnie #2</div>
        <p>Pobierz użytkowników, którzy <strong>nie mają żadnego zamówienia</strong> (LEFT JOIN + NULL).</p>
        <div class="hint">💡 LEFT JOIN orders ON ... WHERE orders.id IS NULL</div>
      </div>

      <div class="challenge">
        <div class="lvl lvl-med">Średnie #3</div>
        <p>Policz ile zamówień złożył każdy użytkownik. Pokaż tylko tych, którzy złożyli więcej niż 1.</p>
        <div class="hint">💡 GROUP BY user_id HAVING COUNT(*) > 1</div>
      </div>

      <h3>🔴 Zaawansowane</h3>

      <div class="challenge">
        <div class="lvl lvl-hard">Trudne #1</div>
        <p>Stwórz 3 tabele: <strong>users</strong>, <strong>posts</strong>, <strong>comments</strong>. Komentarz należy do posta i do użytkownika. Pobierz tytuły postów z liczbą komentarzy.</p>
        <div class="hint">💡 JOIN + GROUP BY posts.id + COUNT(comments.id)</div>
      </div>

      <div class="challenge">
        <div class="lvl lvl-hard">Trudne #2</div>
        <p>Znajdź użytkownika, który wydał łącznie najwięcej (suma wartości jego zamówień).</p>
        <div class="hint">💡 JOIN + GROUP BY + SUM(total) + ORDER BY DESC LIMIT 1</div>
      </div>

      <div class="challenge">
        <div class="lvl lvl-hard">Trudne #3</div>
        <p>Stwórz tabele <strong>students</strong>, <strong>courses</strong> i tabelę pośrednią <strong>enrollments</strong> (relacja wiele-do-wielu). Pobierz kursy, na które zapisany jest dany student.</p>
        <div class="hint">💡 students JOIN enrollments JOIN courses — dwa JOINy przez tabelę pośrednią</div>
      </div>

    </div>

  </div>
</div>

<script>
function showTab(name, btn) {
  ['ddl','dml','sel','rel'].forEach(t => {
    document.getElementById('tab-' + t).style.display = t === name ? '' : 'none';
  });
  document.querySelectorAll('.tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}
function copy(el) {
  const text = el.innerText;
  navigator.clipboard.writeText(text).catch(() => {});
}
</script>

</body>
</html>