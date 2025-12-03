<li class="dropdown" id="minicart-dropdown">
    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
        <i class="fa fa-shopping-cart"></i>
        <span class="badge" id="minicart-qty" style="background-color: #337ab7; color: white;">0</span>
    </a>
    <ul class="dropdown-menu" role="menu" style="min-width: 320px; padding: 0;">
        <div id="minicart-items-container" style="max-height: 400px; overflow-y: auto;">
            <li class="text-center text-muted" style="padding: 15px;">Loading...</li>
        </div>
        <li class="divider" style="margin: 0;"></li>
        <li style="padding: 10px 15px; background: #f8f9fa;">
            <div class="row">
                <div class="col-xs-6"><strong>Total:</strong></div>
                <div class="col-xs-6 text-right"><strong id="minicart-total">$0.00</strong></div>
            </div>
            <div style="margin-top: 10px;">
                <a href="#" class="btn btn-primary btn-block btn-sm">Checkout</a>
            </div>
        </li>
    </ul>
</li>

@push('scripts')
    <script>
        $(document).ready(function () {
            // Routes
            var routes = {
                get: '{{ route("cart.get") }}',
                update: '{{ route("cart.updateProduct") }}',
                delete: '{{ route("cart.deleteProduct") }}'
            };

            // Format Currency
            function formatMoney(amount) {
                return '$' + parseFloat(amount).toFixed(2);
            }

            // Update Cart UI
            function updateCart(loadItems) {
                $.ajax({
                    url: routes.get,
                    method: 'GET',
                    success: function (response) {
                        // Update Badge
                        $('#minicart-qty').text(response.total_qty);

                        // Update Items List if requested
                        if (loadItems) {
                            renderCartItems(response);
                        }
                    },
                    error: function () {
                        if (loadItems) {
                            $('#minicart-items-container').html('<p class="text-danger text-center" style="padding: 15px;">Failed to load cart.</p>');
                        }
                    }
                });
            }

            // Render Items HTML
            function renderCartItems(response) {
                var items = response.items;
                var $container = $('#minicart-items-container');
                $container.empty();

                if (items && items.length > 0) {
                    var list = $('<ul class="list-unstyled" style="margin-bottom:0;"></ul>');

                    $.each(items, function (index, item) {
                        var product = item.product || {}; // Ensure product object exists
                        var price = parseFloat(product.price || 0);
                        var itemTotal = price * item.qty;

                        var li = $('<li style="padding: 10px 15px; border-bottom: 1px solid #eee; position: relative;"></li>');

                        var row = $('<div class="media"></div>');

                        // Image
                        var imgUrl = product.image ? product.image : 'https://via.placeholder.com/50';
                        var imgDiv = $('<div class="media-left">' +
                            '<a href="#">' +
                            '<img class="media-object" src="' + imgUrl + '" alt="' + product.title + '" ' +
                            'style="width: 50px; height: 50px; object-fit: cover;">' +
                            '</a>' +
                            '</div>');

                        // Body
                        var bodyDiv = $('<div class="media-body" style="vertical-align: middle;"></div>');
                        bodyDiv.append('<h5 class="media-heading" ' +
                            'style="font-size: 14px; margin-bottom: 5px; padding-right: 20px;">' +
                            (product.title || 'Product') +
                            '</h5>');
                        bodyDiv.append('<div class="text-muted" style="font-size: 12px;">' +
                            item.qty + ' x ' + formatMoney(price) + ' = ' + formatMoney(itemTotal) +
                            '</div>');

                        // Controls (Qty & Remove)
                        var controlsDiv = $('<div style="margin-top: 5px;"></div>');
                        var qtyInput = $('<input type="number" class="form-control input-sm cart-item-qty" ' +
                            'value="' + item.qty + '" min="1" ' +
                            'style="width: 60px; display: inline-block; margin-right: 5px;">');

                        // Bind Events to Elements
                        qtyInput.on('change', function () {
                            updateItemQty(item.product_id, $(this).val());
                        });

                        var removeBtn = $('<a href="#" class="text-danger pull-right" style="position: absolute; top: 10px; right: 15px;"><i class="fa fa-times"></i></a>');
                        removeBtn.on('click', function (e) {
                            e.preventDefault();
                            removeCartItem(item.product_id);
                        });

                        controlsDiv.append(qtyInput);
                        bodyDiv.append(controlsDiv);

                        row.append(imgDiv);
                        row.append(bodyDiv);
                        li.append(row);
                        li.append(removeBtn);
                        list.append(li);
                    });

                    $container.append(list);
                } else {
                    $container.append('<p class="text-center" style="padding: 15px;">Your cart is empty.</p>');
                }

                $('#minicart-total').text(formatMoney(response.total_price));
            }

            // API: Update Item Quantity
            function updateItemQty(productId, qty) {
                if (qty < 1) return;

                $.ajax({
                    url: routes.update,
                    method: 'PUT', // Assuming PUT based on standard REST, verify with your controller
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId,
                        qty: qty
                    },
                    success: function () {
                        updateCart(true); // Refresh UI
                    }
                });
            }

            // API: Remove Item
            function removeCartItem(productId) {
                $.ajax({
                    url: routes.delete,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId
                    },
                    success: function () {
                        updateCart(true); // Refresh UI
                    }
                });
            }

            // Listen for external cart updates (e.g., from Product Page)
            $(document).on('cart:updated', function () {
                updateCart(false); // Only update badge
            });

            // Initial Load (Badge only)
            updateCart(false);

            // Dropdown Open Event
            $('#minicart-dropdown').on('show.bs.dropdown', function () {
                $('#minicart-items-container').html('<p class="text-center text-muted" style="padding: 15px;">Loading...</p>');
                updateCart(true);
            });

            // Prevent dropdown from closing when interacting with form elements
            $(document).on('click', '#minicart-dropdown .dropdown-menu', function (e) {
                e.stopPropagation();
            });
        });
    </script>
@endpush
