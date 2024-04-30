var app = angular.module('myApp', []);
app.controller('personCtrl', function ($scope, $http, $filter) {

    console.log('-------------scope--------', $scope);
    $scope.obj = documentObj;
    $scope.filterNumber = function () {
        $scope.stampObj.stamp = $scope.stampObj.stamp.replace(/\D/g, '');
    }


    $scope.genericInfoObj = {
        type: '',
        document_number: null,
        document_suffix: '',
        document_create_date: null,
        document_note: ''
    };
    $scope.customerInfoObj = {
        id: null,
        company_name: '',
        address_line_1: '',
        state: '',
        country: '',
        city: '',
        zip: ''
    };
    $scope.paymentObj = {
        wallet_id: null,
        expiry_date: null,
        payment_mode: null
    }
    $scope.insuranceObj = {
        insurance_id: null,
        insurance_amount: null,
        is_stamp: null,
        insurance_number:''
    }
    $scope.productArray = [];
    $scope.stampObj = {
        stamp: null
    };
    var parts = documentObj.document_create_date.split('-');
    var mydate = new Date(parts[2], parts[1] - 1, parts[0]);
    $scope.obj.document_create_date = mydate;
    $scope.obj.expiry_date = mydate;
    $scope.customers = customers;
    $scope.doctors = doctors
    $scope.vats = vats
    $scope.payment_mode = payment_mode
    $scope.insurances = insurances
    $scope.wallets = wallets

    $scope.services = [];

    if (!$scope.obj.id) {
        for (let i = 0; i < $scope.payment_mode.length; i++) {
            if (10 == $scope.payment_mode[i].id) {
                $scope.obj.payment_mode = $scope.payment_mode[i];
                $scope.obj.wallet_id = 1;
                break;
            }
        }
    } else {
        for (let i = 0; i < $scope.payment_mode.length; i++) {
            if ($scope.obj.payment_mode.id == $scope.payment_mode[i].id) {
                $scope.obj.payment_mode = $scope.payment_mode[i];
                break;
            }
        }
    }




    $scope.services = $scope.doctors;
    $scope.genericInfoModel = function () {
        $scope.genericInfoObj.type = $scope.obj.type;
        $scope.genericInfoObj.document_number = $scope.obj.document_number;
        $scope.genericInfoObj.document_suffix = $scope.obj.document_suffix;
        $scope.genericInfoObj.document_create_date = $scope.obj.document_create_date;
        $scope.genericInfoObj.document_note = $scope.obj.document_note;
        $("#genericInfoModel").modal('show');
    }

    $scope.genericInfoModelClose = function () {
        $scope.obj.type = $scope.genericInfoObj.type;
        $scope.obj.document_number = $scope.genericInfoObj.document_number;
        $scope.obj.document_suffix = $scope.genericInfoObj.document_suffix;
        $scope.obj.document_create_date = $scope.genericInfoObj.document_create_date;
        $scope.obj.document_note = $scope.genericInfoObj.document_note;
        $("#genericInfoModel").modal('hide');
    }

    $scope.openCustomer = function () {
        $scope.customerInfoObj.id = $scope.obj.customer.id;
        $scope.customerInfoObj.company_name = $scope.obj.customer.company_name;
        $scope.customerInfoObj.first_name = $scope.obj.customer.first_name;
        $scope.customerInfoObj.last_name = $scope.obj.customer.last_name;
        $scope.customerInfoObj.company_name = $scope.obj.customer.company_name;
        $scope.customerInfoObj.address_line_1 = $scope.obj.customer.address_line_1;
        $scope.customerInfoObj.country = $scope.obj.customer.country || 'IT';
        $scope.customerInfoObj.state = $scope.obj.customer.state ;
        $scope.customerInfoObj.city = $scope.obj.customer.city;
        $scope.customerInfoObj.zip = $scope.obj.customer.zip;
        $scope.customerInfoObj.fiscal_code = $scope.obj.customer.fiscal_code;
        $scope.customerInfoObj.vat_number = $scope.obj.customer.vat_number;
        $scope.customerInfoObj.is_signed_privacy = $scope.obj.customer.is_signed_privacy ? true : false;
        $("#customerInfoModel").modal('show');
    }

    $scope.closeModel = function () {

        console.log('-----------$scope.customerInfoObj-------', $scope.customerInfoObj);
        $scope.obj.customer.id = $scope.customerInfoObj.id;
        $scope.obj.customer.company_name = $scope.customerInfoObj.company_name ? $scope.customerInfoObj.company_name : '';
        $scope.obj.customer.first_name = $scope.customerInfoObj.first_name;
        $scope.obj.customer.last_name = $scope.customerInfoObj.last_name;
        $scope.obj.customer.address_line_1 = $scope.customerInfoObj.address_line_1;
        $scope.obj.customer.country = $scope.customerInfoObj.country || 'IT' ;
        $scope.obj.customer.state = $scope.customerInfoObj.state ;
        $scope.obj.customer.city = $scope.customerInfoObj.city;
        $scope.obj.customer.zip = $scope.customerInfoObj.zip;
        $scope.obj.customer.fiscal_code = $scope.customerInfoObj.fiscal_code;
        $scope.obj.customer.vat_number = $scope.customerInfoObj.vat_number;
        $scope.obj.is_signed_privacy = $scope.customerInfoObj.is_signed_privacy ? true : false;
        console.log('-------------$scope.obj on close---------', $scope.obj);
        $("#customerInfoModel").modal('hide');

    }
    $scope.openModeladdcustomer = function () {
        $("#addcustomer").modal('hide');
    }

    $scope.downloadPrivacy = function (type) {


        if (!$scope.customerInfoObj.id) {
            toastr.error(err3);
            return;
        }

        if (type == 1) {
            window.location.href = '/admin/document/print-download?id=' + $scope.customerInfoObj.id;
        } else {

            ;
            window.open('/admin/document/privacy-print?id=' + $scope.customerInfoObj.id, '', "width=0,height=0");

        }

    }

    $scope.openModelProduct = function () {
        $scope.productArray = [];
        $scope.productArray = JSON.parse(JSON.stringify($scope.obj.products));
        $("#productModel").modal('show');
    }

    $scope.getNameInsu = function (id) {
        let txt = '';
        for (let i = 0; i < $scope.insurances.length; i++) {
            if ($scope.insurances[i].id == id) {
                txt = $scope.insurances[i].name;
                break;
            }
        }
        return txt;
    }

    $scope.openModelStamp = function () {
        $scope.stampObj.stamp = $scope.obj.stamp;
        $("#stampModel").modal('show');
    }
    $scope.openModelInsurance = function () {
        $scope.insuranceObj.insurance_id = $scope.obj.insurance_id;
        $scope.insuranceObj.insurance_amount = $scope.obj.insurance_amount;
        $scope.insuranceObj.is_stamp = $scope.obj.is_stamp;
        $scope.insuranceObj.insurance_number = $scope.obj.insurance_number;
        $("#insuranceModel").modal('show');
    }

    $scope.closeInsurance = function () {
        $scope.obj.insurance_id = $scope.insuranceObj.insurance_id;
        $scope.obj.insurance_amount = $scope.insuranceObj.insurance_amount;
        $scope.obj.is_stamp = $scope.insuranceObj.is_stamp;
        $scope.obj.insurance_number = $scope.insuranceObj.insurance_number;
        $("#insuranceModel").modal('hide');
    }


    $scope.closePaymentModel = function () {
        $scope.obj.payment_mode = $scope.paymentObj.payment_mode;
        $scope.obj.expiry_date = $scope.paymentObj.expiry_date;
        $scope.obj.wallet_id = $scope.paymentObj.wallet_id;
        $("#paymentModel").modal('hide');
    }



    //Change Customer
    $scope.changeCustomer = function (e) {
        for (let i = 0; i < $scope.customers.length; i++) {
            if ($scope.customerInfoObj.id == $scope.customers[i].id) {
                $scope.customerInfoObj = { ...$scope.customers[i] };
                $scope.customerInfoObj.is_signed_privacy = $scope.customerInfoObj.is_signed_privacy ? true : false;
                $scope.customerInfoObj.country = $scope.customerInfoObj.country || 'IT'
                break;
            }
        }
    }

    $scope.getAllServices = function (serviceId) {
        let services = [];
        for (let i = 0; i < $scope.services.length; i++) {
            if (serviceId == $scope.services[i].id) {
                services = $scope.services[i].services;
                break;
            }
        }
        return services;
    }

    $scope.changeDoctor = function (p) {
        let priceObj = { amount: 0, percent: 0, total_with_vat: 0, commision_type: 0, doctor_name: '' };
        for (let i = 0; i < $scope.services.length; i++) {
            if (p.service_id == $scope.services[i].id) {
                let obj;
                p.service_name = $scope.services[i].name;
                for (let j = 0; j < $scope.services[i].services.length; j++) {
                    if (p.doctor_id == $scope.services[i].services[j].id) {
                        obj = $scope.services[i].services[j];
                        break;
                    }
                }
                if (obj) {
                    priceObj = obj;
                    break;
                }

            }
        }
        p.amount = priceObj.amount;
        p.percent = priceObj.percent;
        p.total_with_vat = priceObj.amount;
        p.commision_type = priceObj.commision_type;
        p.doctor_name = priceObj.first_name + ' ' + priceObj.last_name;
    }

    $scope.getTotalWthoutType = function (type = 0) {
        if (type == 0) {
            $scope.obj.totalWithoutVat1 = 0;
            $scope.obj.totalvat1 = 0;
        } else {
            $scope.obj.totalvat0 = 0;
            $scope.obj.totalWithoutVat0 = 0;
        }
        for (let i = 0; i < $scope.obj.products.length; i++) {
            let vatObj = $scope.vatObj($scope.obj.products[i].vat);
            if (vatObj.pension_fund == type) {
                if (type == 0) {
                    $scope.obj.totalWithoutVat1 = ($scope.obj.totalWithoutVat1 || 0) + Number($scope.obj.products[i].amount)
                    $scope.obj.totalvat1 = ($scope.obj.totalvat1) + (Number($scope.obj.products[i].amount) * Number(vatObj.value)) / 100;
                } else {
                    $scope.obj.totalWithoutVat0 = ($scope.obj.totalWithoutVat0 || 0) + Number($scope.obj.products[i].amount)
                    $scope.obj.totalvat0 = ($scope.obj.totalvat0) + (Number($scope.obj.products[i].amount) * Number(vatObj.value)) / 100;
                }
            }
        }
        if (type == 0) {
            return $scope.obj.totalWithoutVat1.toFixed(2);
        } else {
            return $scope.obj.totalWithoutVat0.toFixed(2);
        }
    }
    // All Calculations

    $scope.applyCalculations = function () {

        $scope.getTotalWthoutType(0);
        $scope.getTotalWthoutType(1);
        $scope.obj.total_with_vat = $scope.obj.totalWithoutVat1 + $scope.obj.totalvat1 + $scope.obj.totalWithoutVat0 + $scope.obj.totalvat0;
        if ($scope.obj.total_with_vat > 77.47) {
            $scope.obj.stampAmount = 2;
        } else {
            $scope.obj.stampAmount = 0;
        }

        $scope.obj.total_document = $scope.obj.total_with_vat + $scope.obj.stampAmount;
        //  $scope.obj.total_to_pay = $scope.obj.total_document - ($scope.obj.insurance_amount || 0);

        if (typeof $scope.insuranceObj.insurance_amount == null) {
            $scope.obj.insurance_amount = $scope.obj.total_with_vat;
        } else {
            if (!$scope.obj.insurance_id) {
                $scope.obj.insurance_amount = $scope.obj.total_with_vat;
            }
        }
        $scope.obj.total_to_pay = ($scope.obj.insurance_amount || 0);

        if (!$scope.obj.is_stamp) {
            $scope.obj.total_to_pay = $scope.obj.total_to_pay + ($scope.obj.stampAmount || 0);
        }
        $scope.obj.pay_from_insuarnce = $scope.obj.total_document - $scope.obj.total_to_pay;

        $scope.$apply(function () {
            $scope.obj.total_to_pay = $scope.obj.total_to_pay;
            $scope.obj.total_document = $scope.obj.total_document;
            $scope.obj.totalWithoutVat1 = $scope.obj.totalWithoutVat1;
        })


    }
    setInterval(function () {
        $scope.applyCalculations();
    }, 10)

    $scope.addRow = function () {
        $scope.productArray.push({
            service_id: 0,
            doctor_id: 0,
            id: 0,
            name: '',
            percent: 0,
            vat: 35,
            amount: 0,
            total_vat: 0,
            total_with_vat: 0,
            doctor_name: '',
            service_name: ''
        })
    }

    $scope.removeIndex = function (i) {
        $scope.productArray.splice(i, 1)
    }

    $scope.changeVat = function (vat, p) {

        let v = { value: 0 };
        for (let i = 0; i < $scope.vats.length; i++) {
            if (vat === $scope.vats[i].id) {
                v = $scope.vats[i];
            }
        }
        p.total_vat = ((v.value / 100) * p.amount);
        p.total_with_vat = p.amount + p.total_vat;
    }

    $scope.closeProduct = function () {
        $scope.obj.products = [];
        let obj = [];
        for (let i = 0; i < $scope.productArray.length; i++) {
            if ($scope.productArray[i].service_id) {
                obj.push($scope.productArray[i]);
            }
        }
        $scope.obj.products = JSON.parse(JSON.stringify(obj));
        $("#productModel").modal('hide');
    }
    $scope.closeStamp = function () {
        $("#stampModel").modal('hide');
    }



    $scope.vatObj = function (id) {
        let obj = {};
        for (let i = 0; i < $scope.vats.length; i++) {
            if (id == $scope.vats[i].id) {
                obj = $scope.vats[i];
            }
        }
        return obj;
    }











    $scope.openDocumentPayment = function () {
        $scope.paymentObj.payment_mode = $scope.obj.payment_mode;
        $scope.paymentObj.expiry_date = $scope.obj.expiry_date;
        $scope.paymentObj.wallet_id = $scope.obj.wallet_id;
        $("#paymentModel").modal('show');
    }

    $scope.closeStamp = function () {
        $scope.obj.stamp = $scope.stampObj.stamp;
        $("#stampModel").modal('hide');
    }

    $scope.closeStampModel = function () {
        $("#stampModel").modal('hide');
    }
    $scope.closeInsuranceModel = function () {
        $("#insuranceModel").modal('hide');
    }

    $scope.changeWallet = function () {
        if ($scope.paymentObj.payment_mode.id == 3) {
            $scope.paymentObj.wallet_id = 2;
        } else {
            $scope.paymentObj.wallet_id = 1;
        }
    }

    $scope.submitWithNewCode = function (){
        $scope.obj.document_number  = $scope.serverResponse.number;
        $scope.subMitDocument($scope.isStay);
    }

    $scope.submitWithOldCode = function (){
        $scope.obj.allow_old  = true;
        $scope.subMitDocument($scope.isStay);
    }


    

    $scope.subMitDocument = function (isStay) {
        $scope.isStay = isStay;
        toastr.remove();
        if (!$scope.obj.document_number) {
            toastr.error(err1);
            return;
        }

        if (!$scope.obj.document_create_date) {
            toastr.error(err2);
            return;
        }

        if (!$scope.obj.customer.id) {
            toastr.error(err3);
            return;
        }

        if(($scope.obj.products || []).length == 0){
             toastr.error(err4);
             return;
        }

        let isNp = false;
        for(let i=0; i <$scope.obj.products.length; i++){
            if($scope.obj.products[i].service_id==0 || $scope.obj.products[i].doctor_id==0){
                isNp = true;
                break;
            }
        }

        if(isNp){
            toastr.error(err5);
            return;
        }


        $scope.obj.document_create_date = $filter('date')($scope.obj.document_create_date, 'yyyy-MM-dd');
        $scope.obj.expiry_date = $filter('date')($scope.obj.expiry_date, 'yyyy-MM-dd');

        if (!$scope.obj.id) {
            $.post("/admin/document-save", { "_token": crfToken, ...$scope.obj }, function (result) {
                result = JSON.parse(result);
                $scope.serverResponse = result;
                if (result.status) {
                    if (!isStay) {
                        window.localStorage.setItem('_page',result.id);
                        window.location.href = hrefCode;
                    } else {
                        window.location.href = '/admin/document_edit/' + result.id;
                    }

                } else {
                    if(result.number){
                       $("#confirmationModalId").modal('show')
                    }
                }
            });
        } else {
            $.post("/admin/document-update-save", { "_token": crfToken, ...$scope.obj }, function (result) {
                result = JSON.parse(result);
                if (!isStay) {
                    window.localStorage.setItem('_page',result.id);
                    window.location.href = hrefCode;
                } else {
                    window.location.href = '/admin/document_edit/' + result.id;
                }
            });
        }
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': crfToken
        }
    });

    $('#addCustomer').click(function (e) {
        e.preventDefault();
        $('#addCustomerModal').modal('show');
    })
    $('#saveCustBtn').on('click', function () {
        $.ajax({
            type: "post",
            url: "/admin/document_add_customer",
            data: {
                // 'description': $("input[name='description']").val(),

                'first_name': $('#first_name').val(),
                'last_name': $('#last_name').val(),
                'date_of_birth': $('#date_of_birth').val(),
                'place_of_birth': $('#place_of_birth').val(),
                'province_of_birth': $('#province_of_birth').val(),
                'gender': $('#gender').val(),
                'address': $('#address').val(),
                'postal_code': $('#postal_code').val(),
                'city': $('#city').val(),
                'province': $('#province').val(),
                'phone1': $('#phone1').val(),
                'email_pec': $('#email_pec').val(),
                'fiscal_code': $('#fiscal_code').val(),
                'vat_number': $('#vat_number').val(),
                'country': $('#country').val(),
            },
            success: function (result) {
                toastr.options = {
                    "closeButton": true,
                    "newestOnTop": true,
                    "positionClass": "toast-top-right"
                };

                if (result.errors) {
                    jQuery('.alert-danger').show();
                    jQuery('.alert-danger').append(result.errors[0]);
                }
                else {
                    // $("input[name='description']").val('')
                    $('#first_name').val('')
                    $('#last_name').val('')
                    $('#date_of_birth').val('')
                    $('#place_of_birth').val('')
                    $('#province_of_birth').val('')
                    $('#gender').val('')
                    $('#address').val('')
                    $('#postal_code').val('')
                    $('#city').val('')
                    $('#province').val('')
                    $('#phone1').val('')
                    $('#email_pec').val('')
                    $('#fiscal_code').val('')
                    $('#vat_number').val('')
                    $('#country').val('')
                    toastr.success(result.success);
                    $scope.$apply(function () {
                        $scope.customers = [...$scope.customers, ...result.customer];
                        console.log('=========================+++++++++++++++', result.customer);
                        $scope.customerInfoObj.id = result.customer_id;
                        $scope.changeCustomer();
                    });
                    $('#addCustomerModal').modal('hide');
                }


            },

        });
    });
    $('.fiscalcode').on('change', function () {

        var fisca_code = $('.fiscalcode').val();

        //  console.log(fisca_code);
        $.ajax({
            type: "post",
            url: "/admin/customer_search",
            data: {
                'fiscal_code': fisca_code,
            },
            success: function (result) {
                console.log('----------v-------', result);

                try{
                if (result.data == null) {
                    $('#addCustomerModal').modal('show');
                    $('#fiscal_code').val($scope.customerInfoObj.fiscal_code)
                    if(CodiceFiscale.check($scope.customerInfoObj.fiscal_code)){
                        let cfData = CodiceFiscale.computeInverse($scope.customerInfoObj.fiscal_code);
                       $('#first_name').val('')
                       $('#last_name').val('')
                        $('#date_of_birth').val(cfData.birthday)
                        $('#place_of_birth').val(cfData.birthplace)
                        $('#province_of_birth').val(cfData.birthplaceProvincia)
                        $('#gender').val(cfData.gender=='M'?'male':'female').change()
                    } else {
                        $('#first_name').val('')
                        $('#last_name').val('')
                        $('#date_of_birth').val('')
                        $('#place_of_birth').val('')
                        $('#province_of_birth').val('')
                        $('#gender').val('')
                    }

                    $('#fiscal_code').val($scope.customerInfoObj.fiscal_code)
                    
                }

                $('#first_name').val(result.data.first_name)
                $('#last_name').val(result.data.last_name)
                $('#Customer_State').val(result.data.state)
                $('#Customer_City').val(result.data.city)
                $('#Customer_Country').val(result.data.country)
                $('#doccCustAddress').val(result.data.address_line_1)
                $('#Customer_Zip').val(result.data.zip)
                $('#Customer_vat_number').val(result.data.vat_number)

                $scope.customerInfoObj.id = result.data.customer_id;
                $scope.customerInfoObj.company_name = result.data.company_name;
                $scope.customerInfoObj.first_name = result.data.first_name;
                $scope.customerInfoObj.last_name = result.data.last_name;
                $scope.customerInfoObj.address_line_1 = result.data.address_line_1;
                $scope.customerInfoObj.country = result.data.country || 'IT';
                $scope.customerInfoObj.state = result.data.state ;
                $scope.customerInfoObj.city = result.data.city;
                $scope.customerInfoObj.zip = result.data.zip;
                $scope.customerInfoObj.fiscal_code = result.data.fiscal_code;
                $scope.customerInfoObj.vat_number = result.data.vat_number;
                $scope.customerInfoObj.is_signed_privacy = result.data.is_signed_privacy ? true : false;

                if (result.errors) {
                    jQuery('.alert-danger').show();
                    jQuery('.alert-danger').append(result.errors[0]);
                }
                else {
                    // $("input[name='description']").val('')

                    if(CodiceFiscale.check($scope.customerInfoObj.fiscal_code)){
                        let cfData = CodiceFiscale.computeInverse(cf);
                        $('#first_name').val(cfData.name)
                        $('#last_name').val(cfData.surname)
                        $('#date_of_birth').val(cfData.birthday)
                        $('#place_of_birth').val(cfData.birthplace)
                        $('#province_of_birth').val(cfData.birthplaceProvincia)
                        $('#gender').val(cfData.gender)
                    } else {
                        $('#first_name').val('')
                        $('#last_name').val('')
                        $('#date_of_birth').val('')
                        $('#place_of_birth').val('')
                        $('#province_of_birth').val('')
                        $('#gender').val('')
                    }

                    $('#address').val('')
                    $('#postal_code').val('')
                    $('#city').val('')
                    $('#province').val('')
                    $('#phone1').val('')
                    $('#email_pec').val('')
                    $('#fiscal_code').val($scope.customerInfoObj.fiscal_code)
                    $('#vat_number').val('')
                    $('#country').val('')

                    $('#addCustomerModal').modal('hide');
                }

            } catch(e){}

            },

        });
    })
})



app.directive("select2", function ($timeout, $parse) {
    return {
        restrict: 'AC',
        require: 'ngModel',
        link: function (scope, element, attrs) {
            console.log(attrs);
            $timeout(function () {
                element.select2();
                element.select2Initialized = true;
            });

            var refreshSelect = function () {
                if (!element.select2Initialized) return;
                $timeout(function () {
                    element.trigger('change');
                });
            };

            var recreateSelect = function () {
                if (!element.select2Initialized) return;
                $timeout(function () {
                    element.select2('destroy');
                    element.select2();
                });
            };

            scope.$watch(attrs.ngModel, refreshSelect);

            if (attrs.ngOptions) {
                var list = attrs.ngOptions.match(/ in ([^ ]*)/)[1];
                // watch for option list change
                scope.$watch(list, recreateSelect);
            }

            if (attrs.ngDisabled) {
                scope.$watch(attrs.ngDisabled, refreshSelect);
            }
        }
    };
});

$('#doccCustCity').on('change', function () {
    var fisca_code = $('#doccCustCity').val();

    // $.ajax({
    //     type: "post",
    //     url: "/admin/document_add_customer",
    //     data: {
    //         // 'description': $("input[name='description']").val(),

    //         'first_name': $('#first_name').val(),
    //         'last_name': $('#last_name').val(),
    //         'date_of_birth': $('#date_of_birth').val(),
    //         'place_of_birth': $('#place_of_birth').val(),
    //         'province_of_birth': $('#province_of_birth').val(),
    //         'gender': $('#gender').val(),
    //         'address': $('#address').val(),
    //         'postal_code': $('#postal_code').val(),
    //         'city': $('#city').val(),
    //         'province': $('#province').val(),
    //         'phone1': $('#phone1').val(),
    //         'email_pec': $('#email_pec').val(),
    //         'fiscal_code': $('#fiscal_code').val(),
    //         'vat_number': $('#vat_number').val(),
    //         'country': $('#country').val(),
    //     },
    //     success: function (result) {
    //         toastr.options = {
    //             "closeButton": true,
    //             "newestOnTop": true,
    //             "positionClass": "toast-top-right"
    //         };

    //         if (result.errors) {
    //             jQuery('.alert-danger').show();
    //             jQuery('.alert-danger').append(result.errors[0]);
    //         }
    //         else {
    //             // $("input[name='description']").val('')
    //             $('#first_name').val('')
    //             $('#last_name').val('')
    //             $('#date_of_birth').val('')
    //             $('#place_of_birth').val('')
    //             $('#province_of_birth').val('')
    //             $('#gender').val('')
    //             $('#address').val('')
    //             $('#postal_code').val('')
    //             $('#city').val('')
    //             $('#province').val('')
    //             $('#phone1').val('')
    //             $('#email_pec').val('')
    //             $('#fiscal_code').val('')
    //             $('#vat_number').val('')
    //             $('#country').val('')
    //             toastr.success(result.success);
    //             $scope.$apply(function () {
    //                 $scope.customers = result.customer;
    //                 console.log('=========================+++++++++++++++', result.customer);
    //                 $scope.customerInfoObj.id = result.customer_id;
    //                 $scope.changeCustomer();
    //             });
    //             $('#addCustomerModal').modal('hide');
    //         }


    //     },

    // });
});

$(function () {
    $("#createFiscalCode").click(function () {
        try{
            let fiscalCode = new CodiceFiscale({
                name: $("#first_name").val(),
                surname: $("#last_name").val(),
                gender: $("#gender").val() == 'male' ? 'M' : 'F',
                birthday: $("#date_of_birth").val(),
                birthplace: $("#place_of_birth").val()
            });
    
            $("#fiscal_code").val(fiscalCode.code);
            } catch(err){

        }
      
    })
})