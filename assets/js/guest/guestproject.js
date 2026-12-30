$(document).ready(function(){
	// Admin Change Password
	$("#changepassword").on("click",function(e){
		e.preventDefault();
		formdata = $("#passwordform").serializeArray();
		formdata.push({name:'isAjax',value:1});
		$.ajax({
			url:base_url+'/changepass',
			type:'POST',
			data:formdata,
			dataType:"JSON",
			beforeSend:function(){
				ajaxindicatorstart("Please wait.",base_url);
			},
			success:function(response)
			{
				ajaxindicatorstop();
				if(response.result == 'success')
				{
					alert("password change");
					window.location.href = base_url+'/dashboard';

				}
				else if(response.result =='fail')
				{
					alert("old password does not match")
					$("#passwordform")[0].reset();
				}
				else if(response == 3)
				{
					window.location.href = base_url+'/dashboard';
				}
				else
				{
					appendMsgs("#passwordform",response);
				}
			},
			error:function(){
				ajaxindicatorstop();
			}
		});
	});

	
	/*Visitors*/
		$("#add_guestvisitor").on("click",function(e){
			e.preventDefault();		
			id = $("#e_id").val();
			mobile = $("#isdcode").val() + $("#mobile").val();
			//alert(mobile);
			formdata = $("#add_guestvisitorform").serializeArray();
			$.ajax({
				url:base_url+'/insertguestvisitor/'+id,
				type:'POST',
				data:formdata,
				dataType:"JSON",
				beforeSend:function(){
					ajaxindicatorstart("Please wait.",base_url);
				},
				success:function(response)
				{
					ajaxindicatorstop();
					console.log(response);
					 $('#service').val(null).trigger('change');
					if(response.result == 'success')
					{
						var vName = $.trim($("#add_guestvisitorform input[name='name']").val()) || 'Visitor';
						var vIsd = String($("#isdcode").val() || '91').replace(/\D/g, '');
						var vMob = String($("#mobile").val() || '').replace(/\D/g, '');
						var waMsg = $.trim(response.message1 || '') || ('Hello ' + vName + ', thank you for visiting our stall at ' + (response.exhibition_name || 'the exhibition') + '!');
						var waUrl = vMob ? ('https://wa.me/' + vIsd + vMob + '?text=' + encodeURIComponent(waMsg)) : '';
						$("#add_guestvisitorform")[0].reset();
						$('#dsDupWarning').remove();
						if (typeof window.showVisitorSavedModal === 'function') {
							window.showVisitorSavedModal({
								name: vName,
								waHref: waUrl,
								listUrl: base_url + 'guestvisitors/' + id,
								onScanMore: function () {
									if (window.ExpoCardScanner && typeof window.ExpoCardScanner.open === 'function') {
										window.ExpoCardScanner.open('single');
									}
								}
							});
						} else {
							alert("Visitor Details Added Successfully");
							window.location.href = base_url + 'guestvisitors/' + id;
						}
					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_guestvisitorform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'guestvisitors/'+id;
					}
					else
					{
						appendMsgs("#add_guestvisitorform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});		
	/*Visitors*/
	
	
    $(document).on('change','#category',function(){    
        if($("#category").val()=='Others')
        {
            $('#others').prop('readonly', false);
        }
        else{
            $('#others').prop('readonly', true);
            $('#others').val('');
        }
   });
});