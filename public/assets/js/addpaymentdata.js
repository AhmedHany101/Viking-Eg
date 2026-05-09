
    // Get references to the input elements
    var carPriceInput = document.getElementById('car_price_le');
    var paidCarPriceInput = document.getElementById('paid_car_price_le');
    var remainingCarPriceInput = document.getElementById('remaining_car_price_le');
    var car_price_error_container = document.getElementById('car_price_error_container');

    // Add event listeners to the car price and paid car price inputs
    carPriceInput.addEventListener('input', calculateRemaining);
    paidCarPriceInput.addEventListener('input', calculateRemaining);

    // Function to calculate and update the remaining car price
    function calculateRemaining() {
        var carPrice = parseFloat(carPriceInput.value) || 0;
        var paidCarPrice = parseFloat(paidCarPriceInput.value) || 0;

        if (paidCarPrice > carPrice) {
            car_price_error_container.textContent = 'Error: Paid amount cannot be greater than the car price.';
            remainingCarPriceInput.value = '';
            paidCarPriceInput.value = '';
        } else {
            var remainingCarPrice = carPrice - paidCarPrice;
            car_price_error_container.textContent = '';
            remainingCarPriceInput.value = remainingCarPrice.toFixed(2);
        }
    }

    // Get references to the input elements
    var shippingCostInput = document.getElementById('shipping_cost_le');
    var paidShippingCostInput = document.getElementById('paid_shipping_cost_le');
    var remainingShippingCostInput = document.getElementById('remaining_shipping_cost_le');
    var shipping_cost_error_container = document.getElementById('shipping_cost_error_container');

    // Add event listeners to the shipping cost and paid shipping cost inputs
    shippingCostInput.addEventListener('input', calculateRemaining);
    paidShippingCostInput.addEventListener('input', calculateRemaining);

    // Function to calculate and update the remaining shipping cost
    function calculateRemaining() {
        var shippingCost = parseFloat(shippingCostInput.value) || 0;
        var paidShippingCost = parseFloat(paidShippingCostInput.value) || 0;
        if (paidShippingCost > shippingCost) {
            shipping_cost_error_container.textContent = 'Error: Paid amount cannot be greater than the shipping cost.';
            remainingShippingCostInput.value = '';
            paidShippingCostInput.value = '';
        } else {
            shipping_cost_error_container.textContent = '';
            var remainingShippingCost = shippingCost - paidShippingCost;
            remainingShippingCostInput.value = remainingShippingCost.toFixed(2);
        }

    }

    // Get references to the input elements
    var companyCommissionInput = document.getElementById('company_commission_le');
    var paidCompanyCommissionInput = document.getElementById('paid_company_commission_le');
    var remainingCompanyCommissionInput = document.getElementById('remaining_company_commission_le');
    var company_commission_error_container = document.getElementById('company_commission_error_container');
    // Add event listeners to the company commission and paid company commission inputs
    companyCommissionInput.addEventListener('input', calculateRemaining);
    paidCompanyCommissionInput.addEventListener('input', calculateRemaining);

    // Function to calculate and update the remaining company commission
    function calculateRemaining() {
        var companyCommission = parseFloat(companyCommissionInput.value) || 0;
        var paidCompanyCommission = parseFloat(paidCompanyCommissionInput.value) || 0;

        if (paidCompanyCommission > companyCommission) {
            company_commission_error_container.textContent = 'Error: Paid amount cannot be greater than the Company Commission.';
            remainingCompanyCommissionInput.value = '';
            paidCompanyCommissionInput.value = '';
        } else {
            company_commission_error_container.textContent = '';
            var remainingCompanyCommission = companyCommission - paidCompanyCommission;
            remainingCompanyCommissionInput.value = remainingCompanyCommission.toFixed(2);
        }
    }

    // Get references to the input elements
    var conversionCommissionInput = document.getElementById('conversion_commission_le');
    var paidConversionCommissionInput = document.getElementById('paid_conversion_commission_le');
    var remainingConversionCommissionInput = document.getElementById('remaining_conversion_commission_le');
    var conversion_commission_error_container = document.getElementById('conversion_commission_error_container');

    // Add event listeners to the conversion commission and paid conversion commission inputs
    conversionCommissionInput.addEventListener('input', calculateRemaining);
    paidConversionCommissionInput.addEventListener('input', calculateRemaining);

    // Function to calculate and update the remaining conversion commission
    function calculateRemaining() {
        var conversionCommission = parseFloat(conversionCommissionInput.value) || 0;
        var paidConversionCommission = parseFloat(paidConversionCommissionInput.value) || 0;
        if (paidConversionCommission > conversionCommission) {
            conversion_commission_error_container.textContent = 'Error: Paid amount cannot be greater than the Conversion Commission.';
            remainingConversionCommissionInput.value = '';
            paidConversionCommissionInput.value = '';
        } else {
            conversion_commission_error_container.textContent = '';
            var remainingConversionCommission = conversionCommission - paidConversionCommission;

            remainingConversionCommissionInput.value = remainingConversionCommission.toFixed(2);
        }

    }

    // Get references to the input elements
    var customsInput = document.getElementById('customs_le');
    var paidCustomsInput = document.getElementById('paid_customs_le');
    var remainingCustomsInput = document.getElementById('remaining_customs_le');
    var customs_error_container = document.getElementById('customs_error_container');
    // Add event listeners to the customs and paid customs inputs
    customsInput.addEventListener('input', calculateRemaining);
    paidCustomsInput.addEventListener('input', calculateRemaining);

    // Function to calculate and update the remaining customs
    function calculateRemaining() {
        var customs = parseFloat(customsInput.value) || 0;
        var paidCustoms = parseFloat(paidCustomsInput.value) || 0;
        if (paidCustoms > customs) {
            customs_error_container.textContent = "Error: Paid amount cannot be greater than the Customs Cost.";
            remainingCustomsInput.value = '';
            remainingCustomsInput.value = '';
            paidCustomsInput.value = '';
        } else {
            customs_error_container.textContent = "";
            var remainingCustoms = customs - paidCustoms;
            remainingCustomsInput.value = remainingCustoms.toFixed(2);
        }

    }

    // Get references to the input elements for the first set
    var customsClearanceCommissionInput1 = document.getElementById('customs_clearance_commission_le1');
    var paidCustomsClearanceCommissionInput1 = document.getElementById('paid_customs_clearance_commission_le1');
    var remainingCustomsClearanceCommissionInput1 = document.getElementById('remaining_customs_clearance_commission_le1');
    var customs_clearance_commission__error_container = document.getElementById('customs_clearance_commission__error_container');
    // Add event listeners to the first set of inputs
    customsClearanceCommissionInput1.addEventListener('input', calculateRemaining1);
    paidCustomsClearanceCommissionInput1.addEventListener('input', calculateRemaining1);

    // Function to calculate and update the remaining customs clearance commission for the first set
    function calculateRemaining1() {
        var customsClearanceCommission1 = parseFloat(customsClearanceCommissionInput1.value) || 0;
        var paidCustomsClearanceCommission1 = parseFloat(paidCustomsClearanceCommissionInput1.value) || 0;
        if (paidCustomsClearanceCommission1 > customsClearanceCommission1) {
            paidCustomsClearanceCommissionInput1.value = '';
            remainingCustomsClearanceCommissionInput1.value = '';
            customs_clearance_commission__error_container.textContent = "Error: Paid amount cannot be greater than the Customs Cost.";
        } else {
            customs_clearance_commission__error_container.textContent = "";
            var remainingCustomsClearanceCommission1 = customsClearanceCommission1 - paidCustomsClearanceCommission1;
            remainingCustomsClearanceCommissionInput1.value = remainingCustomsClearanceCommission1.toFixed(2);
        }

    }

    // Get references to the input elements
    var grandTotalInput = document.getElementById('grand_total_le');
    var totalPaidInput = document.getElementById('total_paid_le');
    var totalRemainingInput = document.getElementById('total_remaining_le');

    // Add event listeners to all relevant input elements
    var carpriceInputs = document.querySelectorAll('input[name^="car_price_"]');
    var paidcarpriceInputs = document.querySelectorAll('input[name^="paid_car_price_"]');
    var remainingcarpriceInputs = document.querySelectorAll('input[name^="remaining_car_price_"]');

    var shippingcostInputs = document.querySelectorAll('input[name^="shipping_cost_"]');
    var paidshippingcostInputs = document.querySelectorAll('input[name^="paid_shipping_cost_"]');
    var remainingshippingcostInputs = document.querySelectorAll('input[name^="remaining_shipping_cost_"]');

    var companycommissionInputs = document.querySelectorAll('input[name^="company_commission_"]');
    var paidcompanycommissionInputs = document.querySelectorAll('input[name^="paid_company_commission_"]');
    var remainingcompanycommissionInputs = document.querySelectorAll('input[name^="remaining_company_commission_"]');

    var conversioncommissionInputs = document.querySelectorAll('input[name^="conversion_commission_"]');
    var paidconversioncommissionInputs = document.querySelectorAll('input[name^="paid_conversion_commission_"]');
    var remainingconversioncommissionInputs = document.querySelectorAll('input[name^="remaining_conversion_commission_"]');

    var customsInputs = document.querySelectorAll('input[name^="customs_le"]');
    var paidcustomsInputs = document.querySelectorAll('input[name^="paid_customs_le"]');
    var remainingcustomsInputs = document.querySelectorAll('input[name^="remaining_customs_le"]');

    var customsClearanceCommissionInputs = document.querySelectorAll('input[name^="customs_clearance_commission_"]');
    var paidCustomsClearanceCommissionInputs = document.querySelectorAll('input[name^="paid_customs_clearance_commission_"]');
    var remainingCustomsClearanceCommissionInputs = document.querySelectorAll('input[name^="remaining_customs_clearance_commission_"]');

    carpriceInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidcarpriceInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingcarpriceInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    shippingcostInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidshippingcostInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingshippingcostInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    customsInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidcustomsInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingcustomsInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    companycommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidcompanycommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingcompanycommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    conversioncommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidconversioncommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingconversioncommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    customsClearanceCommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidCustomsClearanceCommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingCustomsClearanceCommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    // Function to calculate and update the grand total, total paid, and total remaining
    function updateTotals() {
        var grandTotal = 0;
        var totalPaid = 0;
        var totalRemaining = 0;

        //car price
        carpriceInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });

        paidcarpriceInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });

        remainingcarpriceInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });
        //==================
        //shipping cost
        shippingcostInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });
        paidshippingcostInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });
        remainingshippingcostInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });
        //===================
        //customs cost
        customsInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });
        paidcustomsInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });
        remainingcustomsInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });
        //===========================
        //compony commission 
        companycommissionInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });
        paidcompanycommissionInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });
        remainingcompanycommissionInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });
        //====================================
        //conversion commission
        conversioncommissionInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });
        paidconversioncommissionInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });
        remainingconversioncommissionInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });
        //===========================

        customsClearanceCommissionInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });

        paidCustomsClearanceCommissionInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });

        remainingCustomsClearanceCommissionInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });

        grandTotalInput.value = grandTotal.toFixed(2);
        totalPaidInput.value = totalPaid.toFixed(2);
        totalRemainingInput.value = totalRemaining.toFixed(2);
    }

    $(document).ready(function() {
        $('#userSelect').select2();
    });
