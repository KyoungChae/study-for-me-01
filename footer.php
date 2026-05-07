<style>
	footer {
	    margin: 50px 0;
	}
	.point {
		cursor: pointer;
	}
</style>


<footer>
    <p>
        <span>저자 : 커붕</span><br/>
		<span class='account_span point' onClick='accountClone()' data-clipboard-text='630-045717-01-018'>후원하기 : [기업은행] 630-045717-01-018</span><br/>
		<span class='point' onclick='javascript:window.location.href="https://cubung.com";'>커붕의 다른 사이트 구경하기</span><br/>
        <span>Copyright 2023. cubung. All Rights Reserved.</span>
    </p>
</footer>

<script>
	function accountClone() {
		var clipboard = new ClipboardJS('.account_span');

		clipboard.on('success', function(i) {
			$('.message').html('※ 복사되었습니다. <i class="fa fa-heart" aria-hidden="true" style="color: red;"></i>');
			$('.message').css('display', 'block'); 

			setTimeout(function(){ 
				$('.message').css('display', 'none'); 
			}, 2000);
		});
	}
</script>