
 <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Sale Products</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        
                    </div>
                </div>

<div class="container-fluid">
  <div class="row">
    <!-- left: POS input -->
    <div class="col-md-6">
      <div class="form-group">
        <label for="barcode">Scan Barcode or Enter Code</label>
        <input id="barcode" class="form-control" autofocus autocomplete="off" />
      </div>

      <div id="productInfo" style="display:none">
        <h5 id="pname"></h5>
        <div>Price: <span id="pprice"></span></div>
        <div>Stock: <span id=pstock></span></div>
        <div class="form-inline mt-2">
          <input id="qty" class="form-control mr-2" type="number" value="1" min="1" style="width:100px" />
          <button id="btnAdd" class="btn btn-success">Add to Cart</button>
        </div>
      </div>

      <hr/>

      <h5>Cart</h5>
      <table class="table table-sm cart-table">
        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead>
        <tbody id="cartBody"></tbody>
        <tfoot>
          <tr><th colspan="3" class="text-right">Grand Total</th><th id="grandTotal">0.00</th><th></th></tr>
        </tfoot>
      </table>

      <div class="form-inline">
        <label class="mr-2">Paid</label>
        <input id="paid" class="form-control mr-2" style="width:150px" type="number" min="0" step="0.01" />
        <button id="btnCheckout" class="btn btn-primary">Checkout & Print</button>
      </div>

      <div id="msg" class="mt-2"></div>
    </div>

    <!-- right: quick products / help -->
    <div class="col-md-6">
      <h5>Quick Actions</h5>
      <p>Use a keyboard barcode scanner (it acts like keyboard + Enter). The input above listens for Enter and will auto-find the product.</p>
      <p>After printing the receipt, the POS will automatically clear and be ready for the next customer.</p>

      <h5 class="mt-4">Recently Scanned</h5>
      <ul id="recentList" class="list-group"></ul>
    </div>
  </div>
</div>

<script>
/*
 Improved POS front-end script (jQuery)
 - Auto-add scanned product
 - Prevent price manipulation (client won't send price)
 - Safer printing
 - Validate qty changes against known stock
 - Change calculation & blocking insufficient payment
 - localStorage cart backup
 - Keyboard shortcut (F2) for checkout
*/

const siteUrl = '<?=site_url("pos/")?>';

let cart = []; // { product_id, name, price (client copy only for display), qty, line_total }
let productStocks = {}; // map product_id -> stock (keeps current known stock from last find_product)
let scanningLock = false; // prevents overlapping barcode requests

// restore cart from localStorage
try {
    const saved = localStorage.getItem('pos_cart_v1');
    if (saved) cart = JSON.parse(saved);
} catch(e){ console.warn('could not restore cart', e); }

function persistCart(){
    try { localStorage.setItem('pos_cart_v1', JSON.stringify(cart)); } catch(e){}
}

function computeTotals(){
    // totals computed from cart client-side only for display.
    return cart.reduce((s, it) => s + (Number(it.line_total) || 0), 0);
}

function renderCart(){
    const $b = $('#cartBody'); $b.empty();
    let total = 0;
    cart.forEach((it, idx) => {
        total += Number(it.line_total) || 0;
        $b.append(`<tr data-idx="${idx}">
            <td>${escapeHtml(it.name)}</td>
            <td>${Number(it.price).toFixed(2)}</td>
            <td><input class="form-control qty-input" type="number" value="${it.qty}" min="1" style="width:90px" data-idx="${idx}"></td>
            <td class="line-total">${Number(it.line_total).toFixed(2)}</td>
            <td><button class="btn btn-sm btn-danger btn-remove" data-idx="${idx}">&times;</button></td>
        </tr>`);
    });
    $('#grandTotal').text(total.toFixed(2));
    persistCart();
}

// small helper to avoid XSS when inserting text
function escapeHtml(text){
    if(text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// barcode input handling (Enter typical from scanners)
$('#barcode').on('keydown', function(e){
    if(e.key === 'Enter'){
        const code = $(this).val().trim();
        if(!code) return;
        // prevent overlapping requests
        if(scanningLock) return;
        scanningLock = true;
        $('#barcode').prop('disabled', true);
        $('#msg').empty();
        $.post(siteUrl + 'find_product', { code: code }, function(res){
            scanningLock = false;
            $('#barcode').prop('disabled', false).val('').focus();
            if(!res || !res.status){
                const m = res && res.message ? res.message : 'Product not found';
                $('#msg').html('<div class="alert alert-warning">'+escapeHtml(m)+'</div>');
                return;
            }
            const p = res.product;
            if(!p || !p.id){
                $('#msg').html('<div class="alert alert-warning">Invalid product response</div>');
                return;
            }
            // store latest known stock for this product id
            productStocks[p.id] = Number(p.stock) || 0;

            // Auto-add to cart (default qty 1). This avoids race condition.
            addToCartFromScan(p, 1);

            // add recent list (safe escaped)
            $('#recentList').prepend(`<li class="list-group-item">${escapeHtml(p.name)} (${escapeHtml(p.code || '')})</li>`);

        }, 'json').fail(function(){
            scanningLock = false;
            $('#barcode').prop('disabled', false).focus();
            $('#msg').html('<div class="alert alert-danger">Server error — could not find product</div>');
        });
    }
});

// Add to cart function used by scanner and manual Add button
function addToCartFromScan(product, qty){
    qty = Math.max(1, parseInt(qty) || 1);
    const stock = Number(productStocks[product.id] || product.stock || 0);
    if(qty > stock){
        $('#msg').html('<div class="alert alert-warning">Not enough stock (available: '+stock+')</div>');
        return;
    }
    // If exists, increment
    const exist = cart.find(i => i.product_id == product.id);
    if(exist){
        const newQty = exist.qty + qty;
        if(newQty > stock){
            $('#msg').html('<div class="alert alert-warning">Not enough stock (available: '+stock+')</div>');
            return;
        }
        exist.qty = newQty;
        exist.line_total = Number(exist.qty) * Number(exist.price);
    } else {
        cart.push({
            product_id: product.id,
            name: product.name,
            // price is stored for UI only; server must re-fetch authoritative price
            price: Number(product.price) || 0,
            qty: qty,
            line_total: (Number(product.price) || 0) * qty
        });
    }
    renderCart();
    $('#msg').html('<div class="alert alert-success">Added to cart: '+escapeHtml(product.name)+'</div>');
}

// If you still have a manual Add button flow that uses currentProduct:
let currentProduct = null; // this will not be required if using auto-add scanning
$('#btnAdd').on('click', function(){
    if(!currentProduct){
        $('#msg').html('<div class="alert alert-warning">No product selected</div>');
        return;
    }
    const qty = parseInt($('#qty').val()) || 1;
    addToCartFromScan(currentProduct, qty);
    currentProduct = null;
    $('#productInfo').hide();
});

// update qty in cart (validate against productStocks)
$(document).on('change', '.qty-input', function(){
    const idx = $(this).data('idx');
    const v = Math.max(1, parseInt($(this).val()) || 1);
    const item = cart[idx];
    if(!item) return;
    const knownStock = Number(productStocks[item.product_id] || 0);
    if(knownStock && v > knownStock){
        $('#msg').html('<div class="alert alert-warning">Quantity exceeds stock (available: '+knownStock+')</div>');
        // cap at stock
        $(this).val(knownStock);
        item.qty = knownStock;
    } else {
        item.qty = v;
    }
    item.line_total = Number(item.price) * Number(item.qty);
    renderCart();
});

// remove item
$(document).on('click', '.btn-remove', function(){
    const idx = $(this).data('idx');
    cart.splice(idx, 1);
    renderCart();
});

// Helper to calculate and show change (and validate payment) BEFORE sending to server
function validatePaymentAndGetChange(){
    const paid = parseFloat($('#paid').val()) || 0;
    const total = computeTotals();
    const change = Number(paid) - Number(total);
    return { paid, total, change };
}

// Checkout
$('#btnCheckout').on('click', function(){
    if(cart.length === 0){ $('#msg').html('<div class="alert alert-warning">Cart empty</div>'); return; }

    const { paid, total, change } = validatePaymentAndGetChange();
    if(paid < total){
        $('#msg').html('<div class="alert alert-danger">Insufficient payment. Total: '+total.toFixed(2)+' Paid: '+paid.toFixed(2)+'</div>');
        return;
    }

    // Build payload: only send product_id and qty. Server must fetch price & validate stock.
    const payload = {
        items: cart.map(i => ({ product_id: i.product_id, qty: i.qty })),
        paid: paid
    };

    $('#btnCheckout').prop('disabled', true);
    $('#msg').html('<div class="alert alert-info">Processing sale...</div>');

    $.ajax({
        url: siteUrl + 'process_sale',
        method: 'POST',
        data: JSON.stringify(payload),
        contentType: 'application/json',
        dataType: 'json',
        timeout: 30000
    }).done(function(res){
        $('#btnCheckout').prop('disabled', false);
        if(!res || !res.status){
            const m = res && res.message ? res.message : 'Sale failed';
            $('#msg').html('<div class="alert alert-danger">'+escapeHtml(m)+'</div>');
            // server may return updated stock info — if so sync it
            if(res && res.updated_stocks){
                Object.assign(productStocks, res.updated_stocks);
            }
            return;
        }

        // success: open receipt and attempt print
        const receiptUrl = siteUrl + 'receipt/' + encodeURIComponent(res.sale_id);
        const w = window.open(receiptUrl, '_blank');
        if(!w){
            // popup blocked
            $('#msg').html('<div class="alert alert-warning">Sale completed. Pop-up blocked — open receipt manually: Invoice '+escapeHtml(res.invoice_no)+'</div>');
        } else {
            // Print when loaded
            w.onload = function(){
                try {
                    w.focus();
                    w.print();
                } catch(e){
                    // printing might fail silently in some browsers
                    console.warn('print failed', e);
                }
            };
        }

        // Clear cart and UI
        cart = [];
        renderCart();
        $('#paid').val('');
        $('#msg').html('<div class="alert alert-success">Sale completed. Invoice: '+escapeHtml(res.invoice_no)+'</div>');
        localStorage.removeItem('pos_cart_v1');

    }).fail(function(jqXHR, textStatus){
        $('#btnCheckout').prop('disabled', false);
        $('#msg').html('<div class="alert alert-danger">Server error: '+escapeHtml(textStatus)+'</div>');
    });
});

// Keyboard shortcut F2 -> Checkout
$(document).on('keydown', function(e){
    if(e.key === 'F2'){
        e.preventDefault();
        $('#btnCheckout').trigger('click');
    }
});

// Ensure barcode keeps focus for quick scanning
$(document).on('click', function(e){
    // if clicked outside inputs, focus barcode
    const tag = e.target.tagName.toLowerCase();
    if(['input','textarea','select','button'].indexOf(tag) === -1){
        $('#barcode').focus();
    }
});

// initial render and focus
$(function(){
    renderCart();
    $('#barcode').focus();
});
</script>
<!--
</body>
</html>-->
