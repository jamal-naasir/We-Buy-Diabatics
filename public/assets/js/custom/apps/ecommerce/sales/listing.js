"use strict";

var KTDataTableFactory = function(pageType) {

    var config;
    var table;
    var datatable;
    // Table configurations for different pages
    const tableConfigs = {
        orders: {
            selector: '#kt_orders_table',
            columns: [
                { orderable: false, targets: 0 },
                { orderable: false, targets: 9 }
            ],
            deleteRoute: 'orders.destroy'
        },
        products: {
            selector: '#kt_products_table',
            columns: [
                { orderable: false, targets: 0 },
                { orderable: false, targets: 4 }
            ],
            deleteRoute: 'products.destroy'
        },
        brands: {
            selector: '#kt_brands_table',
            columns: [
                { orderable: false, targets: 0 },
                { orderable: false, targets: 2 }
            ],
            deleteRoute: 'brands.destroy'
        },
        variants: {
            selector: '#kt_variants_table',
            columns: [
                { orderable: false, targets: 0 },
                { orderable: false, targets: 3 }
            ],
            deleteRoute: 'products.variants.destroy'
        },
        customers: {
            selector: '#kt_customers_table',
            columns: [
                { orderable: false, targets: 0 },
                { orderable: false, targets: 2 }
            ],
            deleteRoute: 'customers.destroy'
        },
        tickets: {
            selector: '#kt_tickets_table',
            columns: [
                { orderable: false, targets: 0 },
                { orderable: false, targets: 4 }
            ],
            deleteRoute: 'tickets.destroy'
        },
        customer_orders: {
            selector: '#kt_customer_orders_table',
            columns: [
                { orderable: false, targets: 0 },
                { orderable: false, targets: 8 }
            ],
        }
    };

    // Initialize DataTable
    const initDatatable = (pageType) => {
        // console.log('🎯 here is pagetype initDatatable :', $,$.fn.dataTable);

        if (!$) {
            return;
        }


        config = tableConfigs[pageType]; // Get configuration
        if (!config) return null;

        // Select table element
        table = document.querySelector(config.selector);
        console.log('🎯 here is table and jquery :', table,$,$.fn.dataTable);

        if (!table) {
            console.warn(`⚠️ Table not found for selector: ${config.selector}`);
            return null;
        }

        if (typeof $.fn.DataTable !== 'function') {
            console.error("DataTable plugin is not available.");
            return null;
        }

        // If already initialized, destroy it to prevent duplicates
        if ($.fn.DataTable.isDataTable(table)) {
            $(table).DataTable().destroy(false);
          }

        console.log('🎯 here is table and jquery after destroy :', table,$,$.fn.dataTable);


        // Reinitialize DataTable
            datatable = $(table).DataTable({
            info: false,
            order: [],
            pageLength: 10,
            scrollX: true,
            columnDefs: config.columns
        });
        datatable.on('draw', function () {
            handleDeleteRows(pageType);
        });
        console.log('🎯 here is datatable after destroy :', datatable);

        return datatable;
    };
    var handleSearchDatatable = (pageType) => {
        const filterSearch = document.querySelector(`[data-kt-${pageType}-filter="search"]`);
        if (filterSearch) {
            filterSearch.addEventListener('keyup', (e) => {
                datatable.search(e.target.value).draw();
            });
        }
    }
    var handleDeleteRows = (pageType) => {

        if (!table) {
            console.warn('Table element is undefined in handleDeleteRows.');
            return;
        }
        // Select all delete buttons

        const deleteButtons = table.querySelectorAll('[data-kt-action="delete_row"]');

        deleteButtons.forEach(d => {
            // Delete button on click
            d.addEventListener('click', function (e) {
                e.preventDefault();

                // Select parent row
                const parent = e.target.closest('tr');
                var id = parent.getAttribute('data-id'); // Assuming each row has a `data-id` attribute for the brand ID

                // SweetAlert2 pop up --- official docs reference: https://sweetalert2.github.io/
                Swal.fire({
                    text: `Are you sure you want to delete this ${pageType}?`,
                    icon: "warning",
                    showCancelButton: true,
                    buttonsStyling: false,
                    confirmButtonText: "Yes, delete!",
                    cancelButtonText: "No, cancel",
                    customClass: {
                        confirmButton: "btn fw-bold btn-danger",
                        cancelButton: "btn fw-bold btn-active-light-primary"
                    }
                }).then((result) => {

                    if (result.value) {
                        if (pageType == 'variants') {
                            id = JSON.parse(id);

                        }
                        window.router.delete(route(config.deleteRoute, id), {}, {
                            onSuccess: () => {
                                datatable.row($(row)).remove().draw();
                                Swal.fire({
                                    text: "Item deleted successfully!",
                                    icon: "success",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary"
                                    }
                                });
                            }
                        });
                        datatable.row($(parent)).remove().draw();
                    }
                });
            })
        });
    }


    return {
        init: function(pageType) {
            if (!tableConfigs[pageType]) {
                return;
            }
            console.log('🎯 here is page type after initial :', pageType);

            initDatatable(pageType);
            handleSearchDatatable(pageType);
            // handleDeleteRows(pageType);

        }
    };
}();

// Usage in different pages
if (typeof KTUtil !== 'undefined') {
    KTUtil.onDOMContentLoaded(function () {
        const pageType = document.querySelector('[data-kt-page-type]')?.getAttribute('data-kt-page-type');
        if (pageType) {
            KTDataTableFactory.init(pageType);
            console.log(`🎯 DataTable initialized for page type: ${pageType}`);
        }
    });
}
