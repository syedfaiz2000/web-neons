// $(function(){
//     $(document).on("submit",".reviewForm", function(){

// 		$(this).find('#formResult').removeClass("alert alert-success alert-danger");
//         $(this).find('#briefFormBtn').hide();
// 		$(this).find('#formResult').html('<img src="/order/img/loader.gif" alt="Loading, Please Wait..." />');

// 		var formData = new FormData(this);

//         _ajax.postFormData("/reviewManagement", formData, function (response) {
// 			console.log(response);
//         	if(response.status){
//             $(this).find("input[type='text'], input[type='email'], textarea").val('');
//             $(this).find('#formResult').addClass('alert alert-success').html('Thankyou! Your Query Has Been Sent Successfully. Our Expert will get in touch with you shortly.');

//         	}
//         	else{
//         		generalHelper.errorHandler(["Somthing went wrong"]);
//         	}

//         });
// 	})
// })
(function() {

    var global = {};

    $('#btnSubmit').click(function() {
        if (!global.validate()) {
            document.getElementById("reviewResult").innerHTML = "<span class='alert-danger'>Review Required</span>";
        }
		else{
		$(this).hide();
		$('#reviewLoader').html('<img src="/order/img/loader.gif" alt="Loading, Please Wait..." />');
        //here you can place loader element to show
        $.ajax({
            type: "POST",
            url: "reviewManagement",
            data: global.getQueryString(),
            success: function(response) {
                var responseData = JSON.parse(response);
				$('#btnSubmit').show();
				$('#reviewLoader').html('');
                $('.success').css('display', 'block')
                if (responseData.status) {
                    $('#frm').trigger("reset");
                    document.getElementById("reviewResult").innerHTML = "<span class='alert-success'>" + responseData.message + "</span>";
                } else {
                    document.getElementById("reviewResult").innerHTML = "<span class='alert-danger'>" + responseData.message + "</span>";
                }

            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert(errorThrown);
                //you should hide loader element here
            }
        });
	}
    });
    global.validate = function() {
        var review = $('#Review');

        [review].forEach(function(elem) {
            elem.focus(function() {
                $(this).removeClass('error');
            });
        })
        var errorsCount = 0;

        if (/[a-zA-Z]{3,}/.test(review.val()) === false) {
            errorsCount++;
            addErrorClass(review);
        }


        return errorsCount === 0;

        function addErrorClass(elem) {
            elem.addClass('error');
        }

    }

    global.getQueryString = function() {
        return $('#frm').serialize();
    }
})();