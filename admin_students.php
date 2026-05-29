<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "admin_auth.php";
$course_id  = intval($_GET['course_id']  ?? 0);
$program_id = intval($_GET['program_id'] ?? 0);
$class_id   = intval($_GET['class_id']   ?? 0);

// ─── Fetch pricing from programs table ───
$course_pricing = null;
$plan_labels = ['monthly' => '1 Month', '3month' => '3 Months'];

$stmt = $conn->prepare("
    SELECT p.price, p.duration
    FROM courses c
    JOIN programs p ON c.program_id = p.id
    WHERE c.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$prog = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($prog) {
    $monthly = floatval($prog['price']);
    // 3-month = 15% discount unless duration is 'Ongoing'
    $three_month = round($monthly * 3 * 0.85, 2);
    $course_pricing = [
        'monthly' => $monthly,
        '3month'  => $three_month,
        'label3'  => '3 Month – $' . number_format($three_month, 2),
    ];
    if (strtolower($prog['duration']) === 'ongoing') {
        $plan_labels['3month'] = '3 Months';
    }
}

// Build pricing array for JS
$pricing = [$course_id => $course_pricing];

// ─── ADD STUDENT ───
if (isset($_POST['add_student'])) {
    $conn->begin_transaction();
    try {
        $name        = trim($_POST['name']);
        $email       = trim($_POST['email']);
        $phone       = trim($_POST['phone']);
        $paid_status = ($_POST['paid_status'] ?? 'pending') === 'paid' ? 'paid' : 'pending';
        $plan        = in_array($_POST['plan'] ?? '', ['monthly','3month']) ? $_POST['plan'] : 'monthly';

        // Resolve amount from plan
        $amount = null;
        if ($course_pricing) {
            $amount = ($plan === '3month') ? $course_pricing['3month'] : $course_pricing['monthly'];
        }

        // Handle file upload
        $proof_path = null;
        if (!empty($_FILES['payment_proof']['tmp_name'])) {
            $upload_dir = 'uploads/proofs/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext     = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp','pdf'];
            if (!in_array($ext, $allowed)) throw new Exception("Invalid file type.");
            $filename = 'proof_' . uniqid() . '.' . $ext;
            $dest     = $upload_dir . $filename;
            if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], $dest))
                throw new Exception("File upload failed.");
            $proof_path = $dest;
        }

        $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        $stmt->execute();
        $student_id = $stmt->insert_id;
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id, payment_proof, paid_status, amount, plan) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissds", $student_id, $course_id, $proof_path, $paid_status, $amount, $plan);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("UPDATE courses SET current_students = current_students + 1 WHERE id = ?");
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        // Redirect to prevent form resubmission on page refresh
        header("Location: admin_students.php?course_id=$course_id&program_id=$program_id&class_id=$class_id&added=1");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        die("Error adding student: " . $e->getMessage());
    }
}

// ─── REMOVE STUDENT ───
if (isset($_POST['remove_enroll_id'])) {
    $enroll_id = intval($_POST['remove_enroll_id']);
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("SELECT student_id FROM enrollments WHERE id = ?");
        $stmt->bind_param("i", $enroll_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($row) {
            $student_id = $row['student_id'];
            $stmt = $conn->prepare("DELETE FROM enrollments WHERE id = ?");
            $stmt->bind_param("i", $enroll_id); $stmt->execute(); $stmt->close();
            $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
            $stmt->bind_param("i", $student_id); $stmt->execute(); $stmt->close();
            $stmt = $conn->prepare("UPDATE courses SET current_students = current_students - 1 WHERE id = ?");
            $stmt->bind_param("i", $course_id); $stmt->execute(); $stmt->close();
        }
        $conn->commit();
        header("Location: admin_students.php?course_id=$course_id&program_id=$program_id&class_id=$class_id");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        die("Error removing student: " . $e->getMessage());
    }
}

// ─── FETCH STUDENTS ───
$stmt = $conn->prepare("
    SELECT e.id AS enroll_id, s.name, s.email, s.phone,
           e.payment_proof, e.paid_status, e.amount, e.plan
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    WHERE e.course_id = ?
");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$students = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin – Students</title>
<link rel="stylesheet" href="admin_style.css">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Cairo', sans-serif; background: #f5f2ec; color: #2c2c2a; padding: 24px 16px 60px; }
  .page-wrapper { max-width: 1240px; margin: auto; }

  /* Topbar */
  .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
  .topbar h2 { font-size: 22px; font-weight: 600; }
  .btn-back { background: #fff; border: 1px solid #d6d0c5; padding: 7px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; color: #2c2c2a; transition: background .15s; }
  .btn-back:hover { background: #ece8df; }

  /* Sheet */
  .sheet-wrapper { background: #fff; border-radius: 14px; border: 1px solid #ddd8cc; overflow-x: auto; box-shadow: 0 4px 20px rgba(0,0,0,.07); }
  table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 900px; }
  thead tr { background: #faf7f0; border-bottom: 2px solid #e0d9cc; }
  thead th { padding: 11px 14px; font-weight: 600; font-size: 13px; color: #5f5e5a; text-align: left; white-space: nowrap; }
  thead th.center { text-align: center; }
  th.col-num, td.col-num { width: 44px; text-align: center; color: #888780; font-size: 12px; border-right: 1px solid #ede9e0; }
  tbody tr { border-bottom: 1px solid #ede9e0; transition: background .12s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: #faf7f0; }
  td { padding: 10px 14px; vertical-align: middle; }

  /* Amount cell */
  .amount-cell { text-align: center; }
  .amount-wrap { display: inline-flex; flex-direction: column; align-items: center; gap: 2px; }
  .amount-val { background: #eaf3de; color: #3b6d11; font-weight: 600; font-size: 13px; padding: 3px 10px; border-radius: 6px; white-space: nowrap; }
  .plan-tag { font-size: 11px; color: #888780; font-weight: 600; letter-spacing: .2px; }

  /* Badges */
  .badge-paid { display: inline-flex; align-items: center; gap: 5px; background: #eaf3de; color: #3b6d11; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
  .badge-pending { display: inline-flex; align-items: center; gap: 5px; background: #faeeda; color: #854f0b; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
  .dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }

  /* Proof */
  .proof-thumb { width: 42px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; display: block; cursor: pointer; transition: transform .15s; }
  .proof-thumb:hover { transform: scale(1.1); }
  .proof-link { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; text-decoration: none; border: 1px solid #b5d4f4; background: #e6f1fb; color: #185fa5; padding: 3px 9px; border-radius: 6px; }
  .proof-link:hover { background: #b5d4f4; }
  .no-proof { font-size: 12px; color: #aaa8a2; }

  td.email-cell { color: #185fa5; font-size: 13px; }
  td.phone-cell { font-size: 13px; color: #444; letter-spacing: .3px; }

  .btn-remove { background: none; border: 1px solid #f09595; color: #a32d2d; padding: 4px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: all .15s; }
  .btn-remove:hover { background: #fcebeb; border-color: #e24b4a; }

  /* ── Add Student ── */
  .add-section { background: #fff; border-radius: 14px; border: 1px solid #ddd8cc; padding: 20px 24px; margin-top: 18px; box-shadow: 0 4px 20px rgba(0,0,0,.05); }
  .add-section h3 { font-size: 15px; font-weight: 600; margin-bottom: 14px; color: #2c2c2a; }
  .add-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px; align-items: end; }
  .add-form .field { display: flex; flex-direction: column; gap: 5px; }
  .add-form .field > span { font-size: 12px; font-weight: 600; color: #5f5e5a; text-transform: uppercase; letter-spacing: .4px; }
  .add-form input, .add-form select {
    width: 100%; padding: 8px 12px; border: 1px solid #d6d0c5; border-radius: 8px;
    font-size: 14px; font-family: 'Cairo', sans-serif; background: #faf7f0; color: #2c2c2a;
    outline: none; transition: border .15s, background .15s; height: 38px;
  }
  .add-form input:focus, .add-form select:focus { border-color: #3d7a6b; background: #fff; }

  /* Plan selector */
  .plan-select-wrap { position: relative; }
  .plan-select-wrap select { padding-right: 28px; }
  .plan-price-hint { font-size: 11px; color: #3d7a6b; font-weight: 600; margin-top: 3px; height: 14px; }

  /* File upload */
  .file-upload-label { display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: 1.5px dashed #c5bfb3; border-radius: 8px; background: #faf7f0; cursor: pointer; font-size: 13px; color: #888780; transition: border-color .15s, background .15s; height: 38px; white-space: nowrap; overflow: hidden; }
  .file-upload-label:hover { border-color: #3d7a6b; background: #f0f7f5; color: #2f5d50; }
  .file-upload-label input[type="file"] { display: none; }

  /* Paid toggle */
  .paid-toggle { display: flex; border: 1px solid #d6d0c5; border-radius: 8px; overflow: hidden; height: 38px; }
  .paid-toggle input[type="radio"] { display: none; }
  .paid-toggle label { flex: 1; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 600; cursor: pointer; transition: background .15s, color .15s; background: #faf7f0; color: #888780; padding: 0 10px; white-space: nowrap; }
  .paid-toggle input[value="paid"]:checked + label { background: #eaf3de; color: #3b6d11; }
  .paid-toggle input[value="pending"]:checked + label { background: #faeeda; color: #854f0b; }

  .submit-col { display: flex; align-items: flex-end; }
  .submit-col button { width: 100%; background: linear-gradient(135deg, #2f5d50, #3d7a6b); color: white; padding: 0 22px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; font-family: 'Cairo', sans-serif; font-weight: 600; height: 38px; transition: opacity .15s, transform .15s; }
  .submit-col button:hover { opacity: .9; transform: translateY(-1px); }

  /* Lightbox */
  #lightbox { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.75); z-index: 9999; align-items: center; justify-content: center; }
  #lightbox.open { display: flex; }
  #lightbox img { max-width: 90vw; max-height: 88vh; border-radius: 10px; box-shadow: 0 20px 60px rgba(0,0,0,.5); }
  #lightbox-close { position: absolute; top: 18px; right: 22px; font-size: 28px; color: #fff; cursor: pointer; line-height: 1; user-select: none; }
</style>
</head>
<body>

<div id="lightbox" onclick="closeLightbox()">
  <span id="lightbox-close">&times;</span>
  <img id="lightbox-img" src="" alt="Payment proof">
</div>

<div class="page-wrapper">

  <div class="topbar">
    <h2>Students</h2>
    <a class="btn-back" href="admin_courses.php?program_id=<?= $program_id ?>&class_id=<?= $class_id ?>">← Back</a>
  </div>

  <div class="sheet-wrapper">
    <table>
      <thead>
        <tr>
          <th class="col-num">#</th>
          <th>Name</th>
          <th class="center">Amount</th>
          <th class="center">Status</th>
          <th class="center">Proof</th>
          <th>Email</th>
          <th>Phone</th>
          <th class="center">Remove</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; while ($stu = $students->fetch_assoc()): ?>
        <tr>
          <td class="col-num"><?= $i++ ?></td>

          <td><strong><?= htmlspecialchars($stu['name']) ?></strong></td>

          <td class="amount-cell">
            <?php if ($stu['amount'] !== null && $stu['amount'] > 0): ?>
              <div class="amount-wrap">
                <span class="amount-val">$<?= number_format($stu['amount'], 2) ?></span>
                <?php if (!empty($stu['plan'])): ?>
                  <span class="plan-tag"><?= htmlspecialchars($plan_labels[$stu['plan']] ?? $stu['plan']) ?></span>
                <?php endif; ?>
              </div>
            <?php else: ?>
              <span class="no-proof">—</span>
            <?php endif; ?>
          </td>

          <td class="center">
            <?php $is_paid = !empty($stu['payment_proof']) || strtolower($stu['paid_status'] ?? '') === 'paid'; ?>
            <?php if ($is_paid): ?>
              <span class="badge-paid"><span class="dot"></span>Paid</span>
            <?php else: ?>
              <span class="badge-pending"><span class="dot"></span>Pending</span>
            <?php endif; ?>
          </td>

          <td class="center">
            <?php if (!empty($stu['payment_proof'])): ?>
              <?php $ext = strtolower(pathinfo($stu['payment_proof'], PATHINFO_EXTENSION)); ?>
              <?php if (in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                <img class="proof-thumb" src="<?= htmlspecialchars($stu['payment_proof']) ?>" alt="Proof" onclick="openLightbox(this.src)" title="Click to enlarge">
              <?php else: ?>
                <a class="proof-link" href="<?= htmlspecialchars($stu['payment_proof']) ?>" target="_blank">📎 View</a>
              <?php endif; ?>
            <?php else: ?>
              <span class="no-proof">—</span>
            <?php endif; ?>
          </td>

          <td class="email-cell"><?= htmlspecialchars($stu['email'] ?: '—') ?></td>
          <td class="phone-cell"><?= htmlspecialchars($stu['phone'] ?: '—') ?></td>

          <td class="center">
            <form method="POST" onsubmit="return confirm('Remove this student?');" style="margin:0">
              <input type="hidden" name="remove_enroll_id" value="<?= $stu['enroll_id'] ?>">
              <button class="btn-remove" type="submit">Remove</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Add Student -->
  <div class="add-section">
    <h3>Add Student</h3>
    <form method="POST" enctype="multipart/form-data" class="add-form" onsubmit="return confirm('Add this student?');">

      <div class="field">
        <span>Full Name *</span>
        <input name="name" placeholder="e.g. Aisha Bajaber" required>
      </div>

      <div class="field">
        <span>Email</span>
        <input name="email" placeholder="email@example.com" type="email">
      </div>

      <div class="field">
        <span>Phone</span>
        <input name="phone" placeholder="+44 7700 000000" type="tel">
      </div>

      <div class="field">
        <span>Plan</span>
        <div class="plan-select-wrap">
          <select name="plan" id="plan-select" onchange="updatePriceHint()">
            <?php if ($course_pricing): ?>
              <option value="monthly">1 Month – $<?= number_format($course_pricing['monthly'], 2) ?></option>
              <option value="3month"><?= htmlspecialchars($course_pricing['label3']) ?></option>
            <?php else: ?>
              <option value="monthly">1 Month</option>
              <option value="3month">3 Months</option>
            <?php endif; ?>
          </select>
          <div class="plan-price-hint" id="price-hint"></div>
        </div>
      </div>

      <div class="field">
        <span>Payment Status</span>
        <div class="paid-toggle">
          <input type="radio" name="paid_status" id="status_paid" value="paid">
          <label for="status_paid">✓ Paid</label>
          <input type="radio" name="paid_status" id="status_pending" value="pending" checked>
          <label for="status_pending">⏳ Pending</label>
        </div>
      </div>

      <div class="field">
        <span>Screenshot Proof</span>
        <label class="file-upload-label" id="upload-label">
          <span>📎</span>
          <span id="upload-text">Choose file…</span>
          <input type="file" name="payment_proof" accept="image/*,.pdf" onchange="updateFileName(this)">
        </label>
      </div>

      <div class="submit-col">
        <button type="submit" name="add_student">+ Add Student</button>
      </div>

    </form>
  </div>

</div>

<script>
function openLightbox(src) {
  document.getElementById('lightbox-img').src = src;
  document.getElementById('lightbox').classList.add('open');
}
function closeLightbox() {
  document.getElementById('lightbox').classList.remove('open');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });

function updateFileName(input) {
  const text = document.getElementById('upload-text');
  if (input.files && input.files[0]) {
    const n = input.files[0].name;
    text.textContent = n.length > 22 ? n.substring(0, 20) + '…' : n;
    document.getElementById('upload-label').style.borderColor = '#3d7a6b';
    document.getElementById('upload-label').style.color = '#2f5d50';
  }
}

// Pricing data for JS hint
const prices = <?= json_encode(array_map(fn($p) => [
    'monthly' => $p['monthly'],
    '3month'  => $p['3month'],
], $pricing)) ?>;
const courseId = <?= $course_id ?>;

function updatePriceHint() {
  const plan  = document.getElementById('plan-select').value;
  const hint  = document.getElementById('price-hint');
  const p     = prices[courseId];
  if (!p || !hint) return;
  hint.textContent = plan === '3month'
    ? '→ $' + p['3month'].toFixed(2) + ' total'
    : '→ $' + p['monthly'].toFixed(2) + ' / month';
}
updatePriceHint();
</script>
</body>
</html>
