<?php
// Obtenemos el plan seleccionado
$plan = isset($_GET['plan']) ? $_GET['plan'] : 'Desconocido';
$precio = isset($_GET['precio']) ? $_GET['precio'] : '0';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Formulario de pago</title>

  <style>
    * { box-sizing: border-box; }
    html,body { height:100%; margin:0; font-family: Inter, system-ui; background:#f5f7fb; color:#1f2937; }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 24px;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(39,41,46,0.06);
      padding: 20px;
      display: grid;
      grid-template-columns: 1fr 360px;
      gap: 20px;
    }

    @media (max-width: 880px) { .card { grid-template-columns: 1fr; } }

    h1 { margin: 0 0 12px 0; font-size: 20px; font-weight: 700; }
    p.lead { margin: 0 0 18px 0; color: #4b5563; }

    form.payment-form { display: grid; gap: 12px; }
    .field { display:flex; flex-direction:column; gap:6px; }
    label { font-size: 13px; color: #374151; }

    input, select, textarea {
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #e6e9ef;
      background: #fff;
      outline: none;
      font-size: 14px;
      transition: box-shadow .12s, border-color .12s;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #7c3aed;
      box-shadow: 0 6px 18px rgba(124,58,237,0.08);
    }

    .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .row-3 { display: grid; grid-template-columns: 1fr 120px 100px; gap: 12px; }

    .methods { display:flex; gap:10px; flex-wrap:wrap; }

    .method {
      padding:8px 12px;
      border-radius:10px;
      background:#f3f4f6;
      border:1px solid transparent;
      cursor:pointer;
      display:flex;
      gap:10px;
      align-items:center;
      font-weight:600;
      font-size:13px;
    }

    .method input { display:none; }
    .method.selected {
      background: linear-gradient(180deg,#7c3aed16,#7c3aed0a);
      border-color: #7c3aed;
      color: #5b21b6;
    }

    .summary {
      border-radius: 10px;
      padding: 18px;
      background: linear-gradient(180deg,#ffffff,#fbfdff);
      border: 1px solid #eef2ff;
      height: fit-content;
    }

    .summary h2 { margin:0 0 8px 0; font-size:16px; }
    .summary .line { display:flex; justify-content:space-between; margin:12px 0; color:#374151; }
    .total { font-weight:700; font-size:18px; color:#111827; margin-top:8px; }

    .btn {
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      padding: 12px 14px;
      border-radius: 12px;
      border: none;
      cursor:pointer;
      font-weight:700;
      font-size:14px;
      transition: transform .06s ease, box-shadow .06s ease;
    }

    .btn-primary {
      background: linear-gradient(90deg,#6d28d9,#8b5cf6);
      color:#fff;
      box-shadow: 0 8px 24px rgba(99,102,241,0.18);
    }

    .btn-ghost {
      background: transparent;
      border: 1px solid #e6e9ef;
      color:#374151;
    }

    .message {
      padding: 10px 12px;
      border-radius: 10px;
      background: #fef3f2;
      color: #991b1b;
      border: 1px solid rgba(153,27,27,0.08);
      font-size: 13px;
    }

    .success {
      background:#ecfdf5;
      color:#065f46;
      border:1px solid rgba(6,95,70,0.08);
    }

    .card-art {
      height: 160px;
      border-radius: 10px;
      background: linear-gradient(135deg,#eef2ff,#eff6ff);
      display:flex;
      align-items:center;
      justify-content:center;
      flex-direction:column;
      gap:8px;
      color:#1f2937;
    }

    .cc { font-weight:900; font-size:22px; letter-spacing:2px; color:#3730a3; }
    .muted { color:#9ca3af; font-size:13px; }
  </style>
</head>
<body>

<div class="container">
  <div class="card">

    <div>
      <h1>Pagar tu plan: <span style="color:#6d28d9;"><?php echo htmlspecialchars($plan); ?></span></h1>
      <p class="lead">Completa los datos de pago. Este formulario no cobra realmente, sólo simula.</p>

      <form class="payment-form" id="paymentForm">

        <input type="hidden" id="planSeleccionado" value="<?php echo htmlspecialchars($plan); ?>">
        <input type="hidden" id="precioPlan" value="<?php echo htmlspecialchars($precio); ?>">

        <!-- Métodos -->
        <div class="field">
          <label>Método de pago</label>
          <div class="methods">
            <label class="method selected" data-method="card">
              <input type="radio" name="method" value="card" checked> Tarjeta
            </label>

            <label class="method" data-method="paypal">
              <input type="radio" name="method" value="paypal"> PayPal
            </label>
          </div>
        </div>

        <!-- Campos de tarjeta -->
        <div id="cardFields">
          <div class="field">
            <label>Nombre en la tarjeta</label>
            <input type="text" id="cardName" required placeholder="Nombre completo">
          </div>

          <div class="field">
            <label>Número de tarjeta</label>
            <input type="tel" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
          </div>

          <div class="row-3">
            <div class="field">
              <label>Expiración</label>
              <input type="text" id="expiry" placeholder="08/27" maxlength="5">
            </div>

            <div class="field">
              <label>CVV</label>
              <input type="password" id="cvv" maxlength="4" placeholder="123">
            </div>

         
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Email</label>
            <input type="email" id="email" placeholder="tucorreo@ejemplo.com" required>
          </div>

          <div class="field">
            <label>Teléfono</label>
            <input type="tel" id="phone" placeholder="+52 1 55 1234 5678">
          </div>
        </div>

<div style="display:flex; gap:10px;">
  <button class="btn btn-primary" type="submit">Pagar ahora</button>

  <button class="btn btn-ghost" type="button" id="cancelBtn">
    Cancelar
  </button>
</div>
        <div id="formMessage" style="margin-top:12px;"></div>

      </form>
    </div>

    <aside class="summary">
      <div class="card-art">
     <div class="cc" id="previewNumber">● ● ● ● 0000</div>
<div class="muted" id="previewExpiry">Válida hasta 00/00</div>
      </div>

      <h2>Resumen</h2>
      <div class="line"><span>Plan seleccionado:</span> <span><?php echo htmlspecialchars($plan); ?></span></div>
      <div class="line total"><span>Total:</span> <span>$<?php echo htmlspecialchars($precio); ?> MXN</span></div>

      <p class="muted" style="margin-top:14px;">
        Pago simulado. No se procesa ninguna transacción real.
      </p>
    </aside>

  </div>
</div>

<script>
  // Mostrar número de tarjeta
  document.getElementById("cardNumber").addEventListener("input", function () {
    let value = this.value.replace(/\D/g, "").substring(0, 16);

    // Formatear en bloques 4-4-4-4
    let formatted = value.replace(/(.{4})/g, "$1 ").trim();

    // Últimos 4 dígitos
    let last4 = value.slice(-4).padStart(4, "•");

    document.getElementById("previewNumber").textContent = "● ● ● ● " + last4;
  });

  // Mostrar fecha de expiración
  document.getElementById("expiry").addEventListener("input", function () {
    let value = this.value.replace(/\D/g, "").substring(0, 4);

    if (value.length >= 3) {
      value = value.substring(0, 2) + "/" + value.substring(2, 4);
    }

    document.getElementById("previewExpiry").textContent =
      "Válida hasta " + (value || "00/00");
  });
</script>


<script>
document.getElementById("paymentForm").addEventListener("submit", function(e){
  e.preventDefault();

  const plan = document.getElementById("planSeleccionado").value;
  const precio = document.getElementById("precioPlan").value;

  fetch("procesar_pago.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      plan: plan,
      precio: precio
    })
  })
  .then(data => {
    document.getElementById("formMessage").innerHTML =
      "<div class='message success'>" + data.mensaje + "</div>";

    // Redirigir y refrescar totalmente
    setTimeout(() => {
      window.location.replace("index.php?refresh=" + new Date().getTime());
    }, 1500);
})

  .catch(() => {
      document.getElementById("formMessage").innerHTML =
        "<div class='message'>Error inesperado.</div>";
  });
});

// BOTÓN DE CANCELAR
document.getElementById("cancelBtn").addEventListener("click", function() {
  window.location.href = "index.php";
});
</script>



</body>
</html>
