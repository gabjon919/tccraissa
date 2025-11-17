<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit'])) { 
        include "includes/config.php" ;

        $id_pagamento = $_POST['id_pagamento'];
        $data_pagamento = $_POST['data_pagamento'];
        $data_vencimento = $_POST['data_vencimento'];
        $valor = $_POST['valor'];
        $nome_titular = $_POST['nome_titular'];
        $data_validade = $_POST['data_validade'];
        $numero_cartao = $_POST['numero_parcelas'];
        $cvv = $_POST['cvv'];
        $cpf = $_POST['cpf'];

        $id_usuario = $_POST['id_usuario'];

       //Query para inserir dados
       $sql = "INSERT INTO cartao_credito (data_pagamento, data_vencimento, valor, nome_titular, data_validade, numero_cartao, numero_parcelas, cvv, id_usuario, cpf, email, telefone)

       VALUES ('$data_pagamento', '$data_vencimento', '$valor', '$nome_titular','$data_validade', '$numero_cartao', '$numero_parcelas', '$cvv', '$id_usuario', '$cpf', '$email', '$telefone')";
      
      $result = mysqli_query($conexao, $sql);
    if ($result) {
          header("Location: obrigado.html");
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conexao);
    }

    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Finalizar Compra - Cartão | Gás-Safe</title>
  <style>
    /* =================== ESTILO GERAL =================== */
    :root {
      --bg1:#e6f2ff; --bg2:#b3d1f2; --card-bg:#185074; --accent:#1981bd;
      --muted:#cbd5e1;
    }
    *{box-sizing:border-box}
    body {
      margin:0;
      font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
      background: linear-gradient(135deg,var(--bg1),var(--bg2));
      color:#fff;
    }

    /* =================== CONTEÚDO PRINCIPAL =================== */
    main {
      max-width:920px;
      margin:28px auto;
      display:grid;
      grid-template-columns:1fr 420px;
      gap:20px;
      padding:20px;
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 16px;
    }

    .panel {
      background:var(--card-bg);
      padding:18px;
      border-radius:12px;
      box-shadow:0 6px 18px rgba(0,0,0,.35);
    }
    .card-visual.panel {
      background-color: #1a5980;
      border-radius: 12px;
      padding: 18px;
    }
    .btn:hover {
      background-color: #0066cc;
      transition: background-color 0.3s;
    }

    /* =================== FORMULÁRIO =================== */
    h2{margin-top:0;text-align:left}
    label{display:block;font-size:14px;margin:10px 0 6px;color:var(--muted)}
    input[type="text"], input[type="tel"], input[type="email"], select{
      width:100%;
      padding:10px 12px;
      border-radius:8px;
      border:none;
      background:rgba(255,255,255,0.06);
      color:#fff;
      font-size:15px;
    }
    select {
      appearance: none;
      cursor: pointer;
    }
    select option {
      background-color: #185074;
      color: #fff;
    }
    .row{display:flex;gap:12px}
    .col{flex:1}
    .small{width:120px}
    .btn{
      margin-top:14px;display:inline-block;width:100%;
      background:#013b75;color:#fff;padding:12px;
      border-radius:10px;border:none;font-weight:700;
      cursor:pointer;font-size:16px
    }
    .btn:disabled{opacity:.6;cursor:not-allowed}
    .note{font-size:13px;color:var(--muted);margin-top:8px}
    .error{color:#ffb4b4;font-size:13px;margin-top:6px;display:none}

    /* =================== LOADER =================== */
    .loader { display:none; margin-top:12px; text-align:center; }
    .loader .dot{
      display:inline-block;width:8px;height:8px;margin:0 4px;
      border-radius:50%;background:#fff;opacity:.2;
      animation: blink 1s infinite;
    }
    .loader .dot:nth-child(2){ animation-delay: .2s }
    .loader .dot:nth-child(3){ animation-delay: .4s }
    @keyframes blink{ 0%{opacity:.2} 50%{opacity:1} 100%{opacity:.2} }

    /* =================== CARTÃO VISUAL =================== */
    .card-visual{background:linear-gradient(180deg, rgba(255,255,255,0.03), rgba(0,0,0,0.06));border-radius:14px;padding:18px}
    .credit-card{
      width:100%;border-radius:12px;padding:18px;
      background:linear-gradient(135deg,#124069,#123b55);
      color:#fff;box-shadow:0 8px 30px rgba(0,0,0,0.5)
    }
    .chip{width:48px;height:36px;background:linear-gradient(90deg,#f0c36b,#d9a84a);border-radius:6px}
    .number{letter-spacing:2px;font-size:18px;margin-top:14px}
    .row-between{display:flex;justify-content:space-between;align-items:center}
    .brand{font-weight:700}
    .summary{margin-top:14px;padding:12px;background:rgba(255,255,255,0.03);border-radius:8px;font-size:14px}

    /* =================== RESPONSIVIDADE =================== */
    @media (max-width:980px){
      main{grid-template-columns:1fr;padding:12px}
    }
  </style>
</head>
<body>

<main>
  <!-- =================== FORMULÁRIO DE PAGAMENTO =================== -->
  <section class="panel">
    <h2>Pagamento com Cartão de Crédito/Débito</h2>
 <form id="checkoutFormForm" action='' method='post'>
    
      <!-- Dados principais -->
      <label for="nome">Nome no cartão</label>
      <input id="nome" name="nome_titular" type="text" placeholder="Como no cartão" required>

      <label for="cardNumber">Número do Cartão</label>
      <input id="cardNumber" name="numero_cartao" type="texy" maxlength="19" placeholder="0000 0000 0000 0000" required>

      <div class="row">
        <div class="col">
          <label for="exp">Validade (MM/AA)</label>
          <input id="exp" name="data_validade" type="text" maxlength="5" placeholder="MM/AA" required>
        </div>
        <div class="small">
          <label for="cvv">CVV</label>
          <input id="cvv" name="cvv" type="text" maxlength="4" placeholder="123" required>
        </div>
        <div class="col">
          <label for="cpf">CPF do comprador</label>
          <input id="cpf" name="cpf" type="text" maxlength="14" placeholder="000.000.000-00" required>
        </div>
      </div>

      <!-- Parcelas -->
      <div class="row">
        <div class="col">
          <label for="parcelas">Parcelas</label>
          <select id="parcelas" name="numero_parcelas">
            <option value="1">1x à vista</option>
            <option value="2">2x</option>
            <option value="3">3x</option>
            <option value="4">4x</option>
          </select>
        </div>
      </div>

      <!-- Contato -->
      <label for="email">E-mail (comprovante)</label>
      <input id="email" name="email" type="email" placeholder="seu@exemplo.com" required>

      <label for="telefone">Telefone</label>
      <input id="telefone" name="telefone" type="tel" maxlength="15" placeholder="(00) 00000-0000" required>

      <!-- Mensagem de erro -->
      <div id="error" class="error"></div>

      <!-- Botão de pagar -->
      <button id="payBtn" class="btn" name="submit" type="submit">Pagar R$ 350,00 à vista</button>

      <!-- Loader de processamento -->
      <div class="loader" id="loader">
        <div style="font-size:13px;color:var(--muted);margin-bottom:6px">Processando pagamento</div>
        <span class="dot"></span><span class="dot"></span><span class="dot"></span>
      </div>

      <p class="note">Este é apenas um ambiente de simulação — nenhum dado é enviado para operadoras de cartão.</p>
    </form>
  </section>

  <!-- =================== VISUAL DO CARTÃO E RESUMO =================== -->
  <aside class="card-visual panel">
    <h3>Resumo do Pagamento</h3>

    <!-- Cartão ilustrativo -->
    <div class="credit-card">
      <div class="row-between">
        <div class="chip"></div>
        <div class="brand" id="cardBrand">CARD</div>
      </div>
      <div class="number" id="visualNumber">0000 0000 0000 0000</div>
      <div style="margin-top:16px;display:flex;justify-content:space-between;align-items:center">
        <div>
          <div style="font-size:12px;color:rgba(255,255,255,0.75)">Nome</div>
          <div id="visualName" style="font-weight:600">NOME DO CLIENTE</div>
        </div>
        <div style="text-align:right">
          <div style="font-size:12px;color:rgba(255,255,255,0.75)">Validade</div>
          <div id="visualExp" style="font-weight:600">MM/AA</div>
        </div>
      </div>
    </div>

    <!-- Resumo -->
    <div class="summary">
      <div><strong>Produto:</strong> Kit Gás-Safe</div>
      <div style="margin-top:6px"><strong>Quantidade:</strong> 1</div>
      <div style="margin-top:6px"><strong>Total:</strong> R$ <span id="totalAmount">350,00</span></div>
    </div>
  </aside>
</main>

<!-- =================== SCRIPT JAVASCRIPT =================== -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const el = id => document.getElementById(id);
    const form = el('checkoutForm');
    const payBtn = el('payBtn');
    const errorBox = el('error');
    const loader = el('loader');
    const parcelasEl = el('parcelas');
    const total = 350.00;

    // Elementos do cartão visual
    const visualNumber = el('visualNumber'),
          visualName   = el('visualName'),
          visualExp    = el('visualExp'),
          cardBrand    = el('cardBrand');

    function cardMask(value){ return value.replace(/\D/g,'').slice(0,19).replace(/(.{4})/g,'$1 ').trim(); }
    function expMask(value){ const v=value.replace(/\D/g,'').slice(0,4); return v.length>=3? v.slice(0,2)+'/'+v.slice(2): v; }
    function cpfMask(v){ return v.replace(/\D/g,'').slice(0,11).replace(/(\d{3})(\d{3})(\d{3})(\d{2})?/,'$1.$2.$3-$4').replace(/-undefined/,'').replace(/\.$/,''); }
    function telMask(v){ return v.replace(/\D/g,'').slice(0,11).replace(/^(\d{2})(\d)/g,'($1) $2').replace(/(\d{5})(\d)/,'$1-$2'); }

    function luhnCheck(number) {
      const digits = number.replace(/\D/g,'').split('').reverse().map(n=>parseInt(n,10));
      let sum=0;
      for(let i=0;i<digits.length;i++){
        let val=digits[i];
        if(i%2===1){ val*=2; if(val>9) val-=9; }
        sum+=val;
      }
      return sum%10===0;
    }

    function detectBrand(num) {
      const n=num.replace(/\D/g,'');
      if(/^4/.test(n)) return 'VISA';
      if(/^5[1-5]/.test(n)) return 'MASTERCARD';
      if(/^3[47]/.test(n)) return 'AMEX';
      return 'CARD';
    }

    // Eventos de input
    el('cardNumber').addEventListener('input', e=>{
      e.target.value=cardMask(e.target.value);
      visualNumber.textContent=e.target.value||'0000 0000 0000 0000';
      cardBrand.textContent=detectBrand(e.target.value);
    });
    el('nome').addEventListener('input', e=> visualName.textContent=e.target.value.toUpperCase()||'NOME DO CLIENTE');
    el('exp').addEventListener('input', e=> { e.target.value=expMask(e.target.value); visualExp.textContent=e.target.value||'MM/AA'; });
    el('cvv').addEventListener('input', e=> e.target.value=e.target.value.replace(/\D/g,'').slice(0,4));
    el('cpf').addEventListener('input', e=> e.target.value=cpfMask(e.target.value));
    el('telefone').addEventListener('input', e=> e.target.value=telMask(e.target.value));

    // Atualiza valor do botão de pagamento conforme parcelas
    parcelasEl.addEventListener('change', () => {
      const num = parseInt(parcelasEl.value);
      const valorParcela = (total / num).toFixed(2);
      payBtn.textContent = num === 1 ? `Pagar R$ ${total.toFixed(2)} à vista` : `Pagar ${num}x de R$ ${valorParcela}`;
    });

    function showError(msg){ errorBox.style.display='block'; errorBox.textContent=msg; }
    function clearError(){ errorBox.style.display='none'; errorBox.textContent=''; }

    function validateForm(data){
      clearError();
      if(!data.nome.trim()) return showError('Informe o nome do cartão.'), false;
      const num=data.cardNumber.replace(/\s+/g,'');
      if(num.length<13) return showError('Número incompleto.'), false;
      if(!luhnCheck(num)) return showError('Número inválido.'), false;
      if(!/^\d{2}\/\d{2}$/.test(data.exp)) return showError('Formato de validade deve ser MM/AA.'), false;
      const [mm,yy]=data.exp.split('/').map(Number);
      const now=new Date(), cYY=now.getFullYear()%100, cMM=now.getMonth()+1;
      if(mm<1||mm>12) return showError('Mês inválido.'), false;
      if(yy<cYY||(yy===cYY&&mm<cMM)) return showError('Cartão vencido.'), false;
      const brand=detectBrand(num), cvvLen=(brand==='AMEX'?4:3);
      if(String(data.cvv).length!==cvvLen) return showError(`CVV inválido (precisa de ${cvvLen} dígitos).`), false;
      if(!/\S+@\S+\.\S+/.test(data.email)) return showError('E-mail inválido.'), false;
      if(data.telefone.replace(/\D/g,'').length<10) return showError('Telefone inválido.'), false;
      if(data.cpf.replace(/\D/g,'').length!==11) return showError('CPF inválido.'), false;
      return true;
    }

    function simulatePayment(formData){
      payBtn.disabled=true;
      loader.style.display='block';
      return new Promise((resolve)=>{
        setTimeout(()=>{
          const success=Math.random()>0.05;
          resolve(success? {status:'success'}:{status:'failed',reason:'Pagamento recusado (simulado).'});
        },1400);
      });
    }

    form.addEventListener('submit', async ev=>{
      ev.preventDefault();
      clearError();
      const formData={
        nome:el('nome').value,
        cardNumber:el('cardNumber').value,
        exp:el('exp').value,
        cvv:el('cvv').value,
        email:el('email').value,
        telefone:el('telefone').value,
        cpf:el('cpf').value
      };
      if(!validateForm(formData)) return;
      const res=await simulatePayment(formData);
      loader.style.display='none';
      if(res.status==='success'){
        payBtn.textContent='Pagamento aprovado ✓';
        el('cardNumber').value=''; el('cvv').value=''; el('exp').value='';
        setTimeout(()=> window.location.href='obrigado.html',800);
      } else {
        showError(res.reason||'Erro no pagamento.');
        payBtn.disabled=false;
      }
    });

    window.addEventListener('beforeunload', ()=> {
      el('cardNumber').value=''; el('cvv').value=''; el('exp').value='';
    });
  });
</script>
</body>
</html>
