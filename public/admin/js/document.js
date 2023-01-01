var app = angular.module('myApp', []);
app.controller('personCtrl', function ($scope, $http, $filter) {
    $scope.obj = documentObj;
    var parts = documentObj.document_create_date.split('-');
    var mydate = new Date(parts[2], parts[1] - 1, parts[0]);
    $scope.obj.document_create_date = mydate;
    $scope.obj.expiry_date = mydate;
    $scope.customers = customers;
    $scope.doctors = doctors
    $scope.vats = vats
    $scope.payment_mode = payment_mode
    $scope.insurances = insurances
    $scope.services = [];

    if (!$scope.obj.id) {
        $scope.obj.payment_mode = $scope.payment_mode[0];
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
        $("#genericInfoModel").modal('show');
    }

    $scope.genericInfoModelClose = function () {
        $("#genericInfoModel").modal('hide');
    }

    $scope.openCustomer = function () {
        $("#customerInfoModel").modal('show');
    }

    $scope.closeModel = function () {
        $("#customerInfoModel").modal('hide');
    }
    $scope.openModeladdcustomer = function () {
        $("#addcustomer").modal('hide');
    }

    $scope.openModelProduct = function () {
        $("#productModel").modal('show');
    }
    $scope.openModelStamp = function () {
        $("#stampModel").modal('show');
    }
    $scope.openModelInsurance = function () {
        $("#insuranceModel").modal('show');
    }

    $scope.closeInsurance = function () {
        $("#insuranceModel").modal('hide');
    }


    $scope.closePaymentModel = function () {
        $("#paymentModel").modal('hide');
    }


    //Change Customer 
    $scope.changeCustomer = function () {
        for (let i = 0; i < $scope.customers.length; i++) {
            if ($scope.obj.customer.id == $scope.customers[i].id) {
                $scope.obj.customer = $scope.customers[i];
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



    $scope.addRow = function () {
        $scope.obj.products.push({
            service_id: 0,
            doctor_id: 0,
            id: 0,
            name: '',
            percent: 0,
            vat: 0,
            amount: 0,
            total_vat: 0,
            total_with_vat: 0,
            doctor_name: '',
            service_name: ''
        })
    }

    $scope.removeIndex = function (i) {
        $scope.obj.products.splice(i, 1)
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
        $("#productModel").modal('hide');
    }
    $scope.closeStamp = function () {
        $("#stampModel").modal('hide');
    }

    $scope.getTotalWithoutVat = function () {
        let total = 0;
        for (let i = 0; i < $scope.obj.products.length; i++) {
            total += (Number($scope.obj.products[i].amount) || 0);
        }
        $scope.obj.total = total;
        if ($scope.obj.total > 77.47) {
            $scope.obj.stampAmount = 2;
        }
        return total.toFixed(2);
    }

    $scope.getTotalWithVat = function () {
        let total = 0;
        for (let i = 0; i < $scope.obj.products.length; i++) {
            total += (Number($scope.obj.products[i].total_with_vat) || 0);
        }

        $scope.obj.total_with_vat = total;

        return total.toFixed(2);
    }


    $scope.getTotalWithVatStamp = function () {
        let total = 0;
        for (let i = 0; i < $scope.obj.products.length; i++) {
            total += (Number($scope.obj.products[i].total_with_vat) || 0);
        }
        $scope.obj.total_with_vat_stamp = total + $scope.obj.stampAmount;
        return (total + ($scope.obj.stampAmount || 0)).toFixed(2);

    }
    $scope.gettotalVat = function () {
        let total = 0;
        for (let i = 0; i < $scope.obj.products.length; i++) {
            total += (Number($scope.obj.products[i].total_vat) || 0);
        }
        $scope.obj.total_vat = total;
        return total.toFixed(2);
    }

    $scope.openDocumentPayment = function () {
        $("#paymentModel").modal('show');
    }

    $scope.closeStamp = function () {
        $("#stampModel").modal('hide');
    }

    $scope.closeStampModel = function () {
        $("#stampModel").modal('hide');
    }
    $scope.closeInsuranceModel = function () {
        $("#insuranceModel").modal('hide');
    }


    $scope.subMitDocument = function () {
        if (!$scope.obj.document_number) {
            toastr.error("{{__('messages.document_create_document_number_is_required')}}");
            return;
        }

        if (!$scope.obj.document_create_date) {
            toastr.error("{{__('messages.document_create_document_create_is_required')}}");
            return;
        }

        if (!$scope.obj.customer.id) {
            toastr.error("{{__('messages.document_create_document_customer_is_required')}}");
            return;
        }



        $scope.obj.document_create_date = $filter('date')($scope.obj.document_create_date, 'yyyy-MM-dd');
        $scope.obj.expiry_date = $filter('date')($scope.obj.expiry_date, 'yyyy-MM-dd');

        if (!$scope.obj.id) {
            $.post("/admin/document-save", { "_token": crfToken, ...$scope.obj }, function (result) {
                result = JSON.parse(result);
                if (result.status) {
                    // window.location.href = "/admin/document/{{$documentTypes-> id}}/{{date('m')}}/{{date('Y')}}/1"
                }
            });
        } else {
            $.post("/admin/document-update-save", { "_token": crfToken, ...$scope.obj }, function (result) {
                result = JSON.parse(result);
                if (result.status) {
                    // window.location.href = "/admin/document/{{$documentTypes-> id}}/{{date('m')}}/{{date('Y')}}/1"
                }
            });
        }

    }


});