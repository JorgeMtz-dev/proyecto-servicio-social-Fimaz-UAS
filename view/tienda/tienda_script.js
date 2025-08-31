// view/tienda/tienda_script.js
document.addEventListener('DOMContentLoaded', function() {
    const userCoinsBalanceSpan = document.getElementById('userCoinsBalance');
    const shopItemsGridDiv = document.getElementById('shopItemsGrid');
    const shopResponseMessageDiv = document.getElementById('shopResponseMessage');

    let currentUserCoins = 0;
    let currentItemCost = 10; // Costo fijo por ítem

    function showShopMessage(message, type) {
        if (!shopResponseMessageDiv) return;
        shopResponseMessageDiv.className = 'shop-response-message ' + type;
        shopResponseMessageDiv.textContent = message;
        shopResponseMessageDiv.style.display = 'block';
        setTimeout(() => {
            shopResponseMessageDiv.style.display = 'none';
        }, 4000);
    }

    function renderShopItems(items, userCoins, itemCost) {
        shopItemsGridDiv.innerHTML = ''; // Limpiar
        currentUserCoins = userCoins;
        currentItemCost = itemCost;

        if (userCoinsBalanceSpan) {
            userCoinsBalanceSpan.textContent = userCoins;
        }

        if (!items || items.length === 0) {
            shopItemsGridDiv.innerHTML = '<p class="shop-loading-message">No hay ítems disponibles en la tienda o ya los tienes todos.</p>';
            return;
        }

        items.forEach(item => {
            const itemCard = document.createElement('div');
            itemCard.classList.add('shop-item-card');
            itemCard.dataset.itemId = item.id_objeto;

            const img = document.createElement('img');
            img.src = BASE_URL_USER_SHOP + "view/" + item.contenido;
            img.alt = `Ítem de perfil ${item.id_objeto}`;
            img.onerror = function() { this.src = 'https://placehold.co/120x120/1e1e1e/fff?text=Error'; this.alt = 'Error al cargar';};

            // const itemName = document.createElement('p'); // Opcional si los ítems tienen nombres
            // itemName.classList.add('item-name-shop');
            // itemName.textContent = item.nombre_descriptivo || `Ícono ${item.id_objeto}`;

            const itemCostDisplay = document.createElement('p');
            itemCostDisplay.classList.add('item-cost-shop');
            itemCostDisplay.innerHTML = `<i class="fas fa-coins"></i> ${itemCost}`;

            const buyButton = document.createElement('button');
            buyButton.classList.add('btn-buy-item');
            buyButton.innerHTML = '<i class="fas fa-shopping-cart"></i> Comprar';
            buyButton.type = 'button';

            if (userCoins < itemCost) {
                itemCard.classList.add('locked');
                buyButton.disabled = true;
                buyButton.innerHTML = '<i class="fas fa-lock"></i> Insuficiente';
            } else {
                 buyButton.addEventListener('click', function() {
                    handleBuyItem(item.id_objeto);
                });
            }

            itemCard.appendChild(img);
            // itemCard.appendChild(itemName);
            itemCard.appendChild(itemCostDisplay);
            itemCard.appendChild(buyButton);
            shopItemsGridDiv.appendChild(itemCard);
        });
    }

    function loadShop() {
        if (userCoinsBalanceSpan) userCoinsBalanceSpan.textContent = 'Cargando...';
        if (shopItemsGridDiv) shopItemsGridDiv.innerHTML = '<p class="shop-loading-message">Cargando ítems...</p>';
        console.log(BASE_URL_USER_SHOP + 'controller/UserTiendaController.php?action_user_tienda=loadShopData');
        fetch(BASE_URL_USER_SHOP + 'controller/UserTiendaController.php?action_user_tienda=loadShopData', {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderShopItems(data.items, data.user_coins, data.item_cost);
            } else {
                showShopMessage(data.message || 'Error al cargar datos de la tienda.', 'error');
                if (shopItemsGridDiv) shopItemsGridDiv.innerHTML = '<p class="shop-loading-message">Error al cargar la tienda.</p>';
            }
        })
        .catch(error => {
            console.error('Error en fetch loadShop:', error);
            showShopMessage('Error de conexión al cargar la tienda.', 'error');
            if (shopItemsGridDiv) shopItemsGridDiv.innerHTML = '<p class="shop-loading-message">Error de conexión.</p>';
        });
    }

    function handleBuyItem(idObjeto) {
        if (currentUserCoins < currentItemCost) {
            showShopMessage('No tienes suficientes monedas para este ítem.', 'error');
            return;
        }

        if (!confirm(`¿Deseas comprar este ítem por ${currentItemCost} monedas?`)) {
            return;
        }
        showShopMessage('Procesando compra...', 'info');
        
        // Deshabilitar todos los botones de compra temporalmente
        document.querySelectorAll('.btn-buy-item').forEach(btn => btn.disabled = true);


        fetch(BASE_URL_USER_SHOP + 'controller/UserTiendaController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action_user_tienda: 'buyItem',
                id_objeto: idObjeto
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showShopMessage(data.message || '¡Compra realizada con éxito!', 'success');
                // Actualizar la vista de la tienda con los nuevos datos
                renderShopItems(data.items, data.user_coins, currentItemCost); 
            } else {
                showShopMessage(data.message || 'Error al realizar la compra.', 'error');
                // Habilitar botones de nuevo si la compra falla y no es por falta de monedas
                 document.querySelectorAll('.btn-buy-item').forEach(btn => {
                    const card = btn.closest('.shop-item-card');
                    if (card && !card.classList.contains('locked')) {
                        btn.disabled = false;
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error en fetch buyItem:', error);
            showShopMessage('Error de conexión al procesar la compra.', 'error');
            document.querySelectorAll('.btn-buy-item').forEach(btn => {
                const card = btn.closest('.shop-item-card');
                if (card && !card.classList.contains('locked')) {
                    btn.disabled = false;
                }
            });
        });
    }

    // Carga inicial de la tienda
    loadShop();
});
