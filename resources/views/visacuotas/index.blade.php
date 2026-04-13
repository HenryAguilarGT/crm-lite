@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Calculadora Visa Cuotas</h1>
    <form id="cuotasForm" class="card p-4 shadow-sm">
        <div class="mb-3">
        <label for="monto" class="form-label">Monto (Q)</label>
        <input type="number" class="form-control" id="monto" required>
        </div>

        <div class="mb-3">
        <label for="cuotas" class="form-label">Cantidad de Cuotas</label>
        <select class="form-select" id="cuotas" required>
            <option value="2">2 Cuotas</option>
            <option value="3">3 Cuotas</option>
            <option value="6">6 Cuotas</option>
            <option value="9">9 Cuotas</option>
            <option value="12">12 Cuotas</option>
            <option value="15">15 Cuotas</option>
            <option value="18">18 Cuotas</option>
        </select>
        </div>

        <div class="mb-3">
        <label for="recargo" class="form-label">Recargo (%)</label>
        <input type="number" class="form-control" id="recargo" step="0.01" required>
        <small class="form-text text-muted">Ver <a href="#" data-bs-toggle="modal" data-bs-target="#recargoModal">porcentajes sugeridos</a></small>
        </div>

        <div class="mb-3">
        <label for="iva" class="form-label">IVA (%)</label>
        <select class="form-select" id="iva" required>
            <option value="0">0%</option>
            <option value="0.05">5%</option>
            <option value="0.12">12%</option>
        </select>
        </div>

        <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Calcular</button>
        <button type="button" class="btn btn-secondary" id="resetBtn">Reiniciar</button>
        <button type="button" class="btn btn-outline-dark ms-auto" id="printBtn">Imprimir</button>
        </div>
    </form>

    <div id="resultado" class="mt-5 d-none">
        <h4>Resultado</h4>
        <ul class="list-group">
        <li class="list-group-item"><strong>Recargo (Q):</strong> <span id="recargoQ"></span></li>
        <li class="list-group-item"><strong>Total con Recargo:</strong> <span id="totalFinal"></span></li>
        <li class="list-group-item"><strong>IVA:</strong> <span id="ivaValor"></span></li>
        <li class="list-group-item"><strong>Total Final con IVA:</strong> <span id="totalConIva"></span></li>
        <li class="list-group-item"><strong>Cuota mensual:</strong> <span id="cuotaMensual"></span></li>
        </ul>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="recargoModal" tabindex="-1" aria-labelledby="recargoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="recargoModalLabel">% Mensual</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
            <ul class="list-group">
            <li class="list-group-item">2 cuotas = 5.25%</li>
            <li class="list-group-item">3 cuotas = 5.25%</li>
            <li class="list-group-item">6 cuotas = 7.24%</li>
            <li class="list-group-item">9 cuotas = 8.55%</li>
            <li class="list-group-item">12 cuotas = 9.54%</li>
            <li class="list-group-item">15 cuotas = 10.00%</li>
            <li class="list-group-item">18 cuotas = 12.00%</li>
            </ul>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('cuotasForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const monto = parseFloat(document.getElementById('monto').value);
      const cuotas = parseInt(document.getElementById('cuotas').value);
      const recargo = parseFloat(document.getElementById('recargo').value);
      const ivaTasa = parseFloat(document.getElementById('iva').value);

      const recargoQ = monto * (recargo / 100);
      const totalFinal = monto + recargoQ;
      const iva = totalFinal * ivaTasa;
      const totalConIva = totalFinal + iva;
      const cuotaMensual = totalConIva / cuotas;

      document.getElementById('recargoQ').textContent = `Q${recargoQ.toFixed(2)}`;
      document.getElementById('totalFinal').textContent = `Q${totalFinal.toFixed(2)}`;
      document.getElementById('ivaValor').textContent = `Q${iva.toFixed(2)}`;
      document.getElementById('totalConIva').textContent = `Q${totalConIva.toFixed(2)}`;
      document.getElementById('cuotaMensual').textContent = `Q${cuotaMensual.toFixed(2)}`;

      document.getElementById('resultado').classList.remove('d-none');
    });

    document.getElementById('resetBtn').addEventListener('click', function() {
      document.getElementById('cuotasForm').reset();
      document.getElementById('resultado').classList.add('d-none');
    });

    document.getElementById('printBtn').addEventListener('click', function() {
      window.print();
    });
  </script>
@endsection
