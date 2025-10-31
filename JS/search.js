$(document).ready(function(){

	$("#live_search").keyup(function(){

		var input = $(this).val();

		if (input != " "){
			$.ajax({
				url:"search-products.php",
				method:"POST",
				data:{input : input},

				success:function(data){
					$("#searchresult").html(data);
				}
			});
		}else{
			$("#searchresult").css("display","none");
		} 
	});
});