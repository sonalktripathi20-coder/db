$(document).ready(function(){
	// Admin Change Password
	$("#changepassword").on("click",function(e){
		e.preventDefault();
		formdata = $("#passwordform").serializeArray();
		formdata.push({name:'isAjax',value:1});
		$.ajax({
			url:base_url+'changepass',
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

	/*Companies*/
		$("#add_companies").on("click",function(e){
			e.preventDefault();		
			formdata = $("#add_companiesform").serializeArray();
			$.ajax({
				url:base_url+'insertcompanies',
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
					if(response.result == 'success')
					{
						alert("Companies Details Added Successfully");
						$("#add_companiesform")[0].reset();
						window.location.href = base_url+'companies';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_companiesform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'companies';
					}
					else
					{
						appendMsgs("#add_companiesform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_companies").on("click",function(e){
			e.preventDefault();
			id = $("#c_id").val();
			formdata = $("#update_companiesform").serializeArray();
			$.ajax({
				url:base_url+'updatecompanies/'+id,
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
						alert("Companies Details Updated Successfully");
						$("#update_companiesform")[0].reset();
						window.location.href = base_url+'companies';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_companiesform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'companies';
					}
					else
					{
						appendMsgs("#update_companiesform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Companies*/

	/*Services*/
		$("#add_services").on("click",function(e){
			e.preventDefault();		
			formdata = $("#add_servicesform").serializeArray();
			$.ajax({
				url:base_url+'insertservices',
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
					if(response.result == 'success')
					{
						alert("Services Details Added Successfully");
						$("#add_servicesform")[0].reset();
						window.location.href = base_url+'services';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_servicesform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'services';
					}
					else
					{
						appendMsgs("#add_servicesform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_services").on("click",function(e){
			e.preventDefault();
			id = $("#s_id").val();
			formdata = $("#update_servicesform").serializeArray();
			$.ajax({
				url:base_url+'/updateservices/'+id,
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
						alert("Services Details Updated Successfully");
						$("#update_servicesform")[0].reset();
						window.location.href = base_url+'services';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_servicesform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'services';
					}
					else
					{
						appendMsgs("#update_servicesform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Services*/

	/*Exhibition*/
		$("#add_exhibition").on("click",function(e){
			e.preventDefault();		
			formdata = $("#add_exhibitionform").serializeArray();
			$.ajax({
				url:base_url+'/insertexhibition',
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
					if(response.result == 'success')
					{
						alert("Exhibitions Details Added Successfully");
						$("#add_exhibitionform")[0].reset();
						window.location.href = base_url+'exhibition';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_exhibitionform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'exhibition';
					}
					else
					{
						appendMsgs("#add_exhibitionform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_exhibition").on("click",function(e){
			e.preventDefault();
			id = $("#e_id").val();
			formdata = $("#update_exhibitionform").serializeArray();
			$.ajax({
				url:base_url+'/updateexhibition/'+id,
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
						alert("Exhibition Details Updated Successfully");
						$("#update_exhibitionform")[0].reset();
						window.location.href = base_url+'exhibition';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_exhibitionform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'exhibition';
					}
					else
					{
						appendMsgs("#update_exhibitionform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Exhibition*/

	/*GuestLogin*/
		$("#add_guestlogin").on("click",function(e){
			e.preventDefault();					
			formdata = $("#add_guestloginform").serializeArray();
			$.ajax({
				url:base_url+'/insertguestlogin',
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
					if(response.result == 'success')
					{
						alert("GuestLogin Details Added Successfully");
						$("#add_guestloginform")[0].reset();
						window.location.href = base_url+'guests';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_guestloginform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'guests';
					}
					else
					{
						appendMsgs("#add_guestloginform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_guestlogin").on("click",function(e){
			e.preventDefault();
			id = $("#gl_id").val();
			formdata = $("#update_guestloginform").serializeArray();
			$.ajax({
				url:base_url+'/updateguestlogin/'+id,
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
						alert("GuestLogin Details Updated Successfully");
						$("#update_guestloginform")[0].reset();
						window.location.href = base_url+'guests';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_guestloginform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'guests';
					}
					else
					{
						appendMsgs("#update_guestloginform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
		//password change
		$("#update_guestpassword").on("click",function(e){
			e.preventDefault();
			id = $("#gl_id").val();
			formdata = $("#update_guestpasswordform").serializeArray();
			$.ajax({
				url:base_url+'/updatepasswordguest/'+id,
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
						alert("Guest Password Change Successfully");
						$("#update_guestpasswordform")[0].reset();
						window.location.href = base_url+'guests';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_guestpasswordform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'guests';
					}
					else
					{
						appendMsgs("#update_guestpasswordform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*GuestLogin*/

	/*Business Category*/
		$("#add_businesscategory").on("click",function(e){
			e.preventDefault();		
			formdata = $("#add_businesscategoryform").serializeArray();
			$.ajax({
				url:base_url+'/insertbusinesscategory',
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
					if(response.result == 'success')
					{
						alert("Business Category Details Added Successfully");
						$("#add_businesscategoryform")[0].reset();
						window.location.href = base_url+'businesscategory';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_businesscategoryform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'businesscategory';
					}
					else
					{
						appendMsgs("#add_businesscategoryform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_businesscategory").on("click",function(e){
			e.preventDefault();
			id = $("#bc_id").val();
			formdata = $("#update_businesscategoryform").serializeArray();
			$.ajax({
				url:base_url+'/updatebusinesscategory/'+id,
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
						alert("Business Category Details Updated Successfully");
						$("#update_businesscategoryform")[0].reset();
						window.location.href = base_url+'businesscategory';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_businesscategoryform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'businesscategory';
					}
					else
					{
						appendMsgs("#update_businesscategoryform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Business Category*/

	/*Visitors*/
		$("#add_visitor").on("click",function(e){
			e.preventDefault();		
			id = $("#e_id").val();
			mobile = $("#isdcode").val() + $("#mobile").val();
			// alert(mobile);
			formdata = $("#add_visitorform").serializeArray();
			$.ajax({
				url:base_url+'/insertvisitor/'+id,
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
					if(response.result == 'success')
					{
						var vName = $.trim($("#add_visitorform input[name='name']").val()) || 'Visitor';
						var vIsd = String($("#isdcode").val() || '91').replace(/\D/g, '');
						var vMob = String($("#mobile").val() || '').replace(/\D/g, '');
						var waMsg = $.trim(response.message1 || '') || ('Hello ' + vName + ', thank you for visiting our stall at ' + (response.exhibition_name || 'the exhibition') + '!');
						var waUrl = vMob ? ('https://wa.me/' + vIsd + vMob + '?text=' + encodeURIComponent(waMsg)) : '';
						$("#add_visitorform")[0].reset();
						$('#dsDupWarning').remove();
						if (typeof window.showVisitorSavedModal === 'function') {
							window.showVisitorSavedModal({
								name: vName,
								waHref: waUrl,
								listUrl: base_url + 'viewvisitors/' + id,
								onScanMore: function () {
									if (window.ExpoCardScanner && typeof window.ExpoCardScanner.open === 'function') {
										window.ExpoCardScanner.open('single');
									}
								}
							});
						} else {
							alert("Visitor Details Added Successfully");
							window.location.href = base_url + 'viewvisitors/' + id;
						}
					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_visitorform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'viewvisitors/'+id;
					}
					else
					{
						appendMsgs("#add_visitorform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_visitor").on("click",function(e){
			e.preventDefault();
			id = $("#v_id").val();
			e_id = $("#e_id").val();
			formdata = $("#update_visitorform").serializeArray();
			$.ajax({
				url:base_url+'/updatevisitor/'+id,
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
						alert("Visitor Details Updated Successfully");
						$("#update_visitorform")[0].reset();
						window.location.href = base_url+'viewvisitors/'+e_id;

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_visitorform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'visitor/'+e_id;
					}
					else
					{
						appendMsgs("#update_visitorform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Visitors*/	

	/*Inquiry source*/
		$("#add_source").on("click",function(e){
			e.preventDefault();		
			formdata = $("#add_sourceform").serializeArray();
			$.ajax({
				url:base_url+'/insertsource',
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
					if(response.result == 'success')
					{
						alert("Inquiry Source Added Successfully");
						$("#add_sourceform")[0].reset();
						window.location.href = base_url+'inquirysource';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_sourceform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'inquirysource';
					}
					else
					{
						appendMsgs("#add_servicesform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_source").on("click",function(e){
			e.preventDefault();
			id = $("#is_id").val();
			formdata = $("#update_sourceform").serializeArray();
			$.ajax({
				url:base_url+'updatesource/'+id,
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
						alert("Inquiry Source Details Updated Successfully");
						$("#update_sourceform")[0].reset();
						window.location.href = base_url+'inquirysource';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_sourceform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'inquirysource';
					}
					else
					{
						appendMsgs("#update_sourceform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Inquiry source*/

	/*Inquiry journey*/
		$("#add_journey").on("click",function(e){
			e.preventDefault();		
			formdata = $("#add_journeyform").serializeArray();
			$.ajax({
				url:base_url+'/insertjourney',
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
					if(response.result == 'success')
					{
						alert("Inquiry Journey Added Successfully");
						$("#add_journeyform")[0].reset();
						window.location.href = base_url+'inquiryjourney';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_journeyform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'inquiryjourney';
					}
					else
					{
						appendMsgs("#add_journeyform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_journey").on("click",function(e){
			e.preventDefault();
			id = $("#ij_id").val();
			formdata = $("#update_journeyform").serializeArray();
			$.ajax({
				url:base_url+'updatejourney/'+id,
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
						alert("Inquiry Journey Details Updated Successfully");
						$("#update_journeyform")[0].reset();
						window.location.href = base_url+'inquiryjourney';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_journeyform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'inquiryjourney';
					}
					else
					{
						appendMsgs("#update_journeyform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Inquiry journey*/

	/*Inquiry*/
		$("#add_inquiry").on("click",function(e){
			e.preventDefault();		
			formdata = $("#add_inquiryform").serializeArray();

			$.ajax({
				url:base_url+'insertinquiry',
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
					if(response.result == 'success')
					{
						alert("Inquiry Details Added Successfully");
						$("#add_inquiryform")[0].reset();
						window.location.href = base_url+'inquiry';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#add_inquiryform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'inquiry';
					}
					else
					{
						appendMsgs("#add_inquiryform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});

		$("#update_inquiry").on("click",function(e){
			e.preventDefault();
			id = $("#i_id").val();
			formdata = $("#update_inquiryform").serializeArray();
			$.ajax({
				url:base_url+'updateinquiry/'+id,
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
						alert("Inquiry Details Updated Successfully");
						$("#update_inquiryform")[0].reset();
						window.location.href = base_url+'inquiry';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_inquiryform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'inquiry';
					}
					else
					{
						appendMsgs("#update_inquiryform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Inquiry*/	

	/*Inquiry Remarks Update*/
		$("#update_inquiryremark").on("click",function(e){
			e.preventDefault();
			i_id = $("#i_id").val();
			formdata = $("#update_inquiryremarkform").serializeArray();
			$.ajax({
				url:base_url+'insertinquirystatus/'+i_id,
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
						alert("Inquiry Status Details Updated Successfully");
						$("#update_inquiryremarkform")[0].reset();
						window.location.href = base_url+'inquiry';

					}
					else if(response.result =='fail')
					{
						alert("Something went wrong");
						$("#update_inquiryremarkform")[0].reset();
					}
					else if(response == 3)
					{
						window.location.href = base_url+'inquiry';
					}
					else
					{
						appendMsgs("#update_inquiryremarkform",response);
					}
				},
				error:function(){
					ajaxindicatorstop();
				}
			});
		});
	/*Inquiry Remarks Update*/	
});