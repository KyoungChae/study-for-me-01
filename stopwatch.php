

<style>
	section{
		width:100%;
		height:100%;
		float:left;
		overflow: auto;
	}
	.group {
		position: absolute;
		border-right: 1px solid #dfe1e5;
		height: 100%;
		width: 100px;
	}
	.group ul {
		margin-top: 100px;
	}
	.group ul li {
	    min-height: 30px;
		text-align: center;
		border-bottom: 1px solid #dfe1e5;
		padding: 10px;
		line-height: 30px;
		cursor: pointer;
	}
	.content_div {
		width: 100%;
		height: 100%;
	}
	.content {
		padding-top: 200px;
	}
	.fa-rotate-right {
		font-size: 40px;
	}
	.count {
	    font-size: 50px;
		padding-left: 60px;
	}
	.fa-play, .fa-pause {
		font-size: 90px;
		margin-top: 10px;
		margin-bottom: 40px;
	}
	.fa-pause {
		display:none;
	}
	.content p {
		font-size: 30px;
	}
	.content i {
		cursor: pointer;
	}
	.hour {
		display: none;
	}
	.milisec {
		font-size: 50px;
		width: 70px;
		display: inline-block;
	}

	.update_list {
		margin: 0 40px 100px 140px;
		background-color: rgba(0,0,0,0.03);
		text-align: left;
		padding: 30px 40px;
		border-radius: 20px;
	}
	.update_list strong {
		font-size: 20px;
		cursor: pointer;
	}
	.update_list ul {
		margin: 10px 0 0 20px;
	}
	.yet-right, .ok-down {
		display: none;
	}
	.update_ul {
		display: none;
	}



	/* 기본으로 작성되는 CSS는 576px보다 작은 화면에서 작동 됩니다. */
	/* 가로모드 모바일 디바이스 (가로 해상도가 576px 보다 큰 화면에 적용) */
	@media (min-width: 576px) { 
		.count {
			font-size: 100px;
		}
	} 
	 
	/* 태블릿 디바이스 (가로 해상도가 768px 보다 큰 화면에 적용) */
	@media (min-width: 768px) { 
		.count {
			font-size: 130px;
		}
	} 
	 
	/* 테스크탑 (가로 해상도가 992px 보다 큰 화면에 적용) */
	@media (min-width: 992px) { 
		.count {
			font-size: 150px;
		}
	} 
	 
	/* 큰화면 데스크탑 (가로 해상도가 1200px 보다 큰 화면에 적용) */
	@media (min-width: 1200px) { 
		.count {
			font-size: 150px;
		}
	} 
</style>


<section>
	<div class='group'>
		<ul>
			<li>기본</li>
			<li onclick='groupPlus("1")'><i class="fa-solid fa-plus"></i></li>
		</ul>
	</div>
	<div class='content_div'>
		<div class='content'>
			<i class="fa-solid fa-rotate-right" onclick="resetClock()"></i>
			<div id='stopwatch' class='count'>
				<span id='count'>00:00.00</span>
			</div>
			<i class="fa-solid fa-play" onclick="startClock()"></i>
			<i class="fa-solid fa-pause" onclick="stopClock()"></i>
			<p>시작이 반이다. -아무개!-</p>
		</div>
	</div>

	<div class='update_list'>
		<h2>업데이트 현황</h2>
		<br/>
		<strong onclick='yetUpdateList()'><i class="fa-solid fa-angle-right yet-right"></i><i class="fa-solid fa-angle-down yet-down"></i> 업데이트 예정</strong>
		<ul class='yet_update_ul'>
			<li>새 그룹 만들기 기능추가</li>
			<li>그룹이동 시 스톱워치 데이터 변경</li>
			<li>데이터 베이스 생성 및 연결</li>
			<li>조언 데이터 show hide</li>
			<li>회원가입 기능추가</li>
			<li>로그인 기능추가</li>
			<li>공부 인증 게시판 추가</li>
		</ul>

		<br/>
		<br/>
		<strong onclick='updateList()'><i class="fa-solid fa-angle-right ok-right"></i><i class="fa-solid fa-angle-down ok-down"></i> 업데이트 완료</strong>
		<ul class='update_ul'>
			<li>재시작 시 시간이 리셋되지 않게 수정 [ 24.02.07 ]</li>
			<li>화면 안 띄워도 스톱워치 진행되게 수정 [ 24.02.07 ]</li>
			<li>00:00.00 표시로 좀 더 디테일하게 보이는 형식으로 변경 [ 24.02.07 ]</li>
			<li>업데이트 현황 추가 [ 24.01.23 ]</li>
			<li>홈페이지 구축</li>
			<li>도메인 연결</li>
		</ul>

	</div>



	<?php include('./footer.php'); ?>
</section>

<div style='display: none;'>
	<input type='text' />
</div>



<script type="text/javascript">
	let startTime;
	let elapsedTime = 0;
	let timerInterval;
	
	/* ---- 시계 관련 [시작] ------------------------------------------------------------------ */
	//시계 시작
	function startClock() {
		$('.fa-play').css('display', 'none');
		$('.fa-pause').css('display', 'block');

		startTime = Date.now() - elapsedTime;
		timerInterval = setInterval(updateDisplay, 10);
	}

	//시계 중지
	function stopClock() {
		clearInterval(timerInterval);
		timerInterval = null;

		$('.fa-play').css('display', 'block');
		$('.fa-pause').css('display', 'none');
	}

	// 시간 경과
	function updateDisplay() {
		const elapsedTimeMs = Date.now() - startTime;
		const minutes = Math.floor((elapsedTimeMs / 1000 / 60) % 60);
		const seconds = Math.floor((elapsedTimeMs / 1000) % 60);
		const milliseconds = Math.floor((elapsedTimeMs % 1000) / 10);

		elapsedTime = elapsedTimeMs;

		document.getElementById('count').textContent =
			`${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}.${milliseconds.toString().padStart(2, '0')}`;
	}

	function resetClock() {
		clearInterval(timerInterval);
		timerInterval = null;
		elapsedTime = 0;
		document.getElementById('count').textContent = '00:00.00';
		$('.fa-play').css('display', 'block');
		$('.fa-pause').css('display', 'none');
	}
	/* ---- 시계 관련 [끝] -------------------------------------------------------------------- */


	/* ---- 그룹 관련 [시작] ------------------------------------------------------------------ */
	function groupPlus(e) {
		
	}
	/* ---- 그룹 관련 [끝] -------------------------------------------------------------------- */


	/* ---- 업데이트 관련 [시작] ------------------------------------------------------------------ */
	// 업데이트 예정 리스트 show hide
	function yetUpdateList() {
		if ($(".yet_update_ul").css("display") == "none")
		{
			$('.yet_update_ul').css('display', 'block');
			$('.yet-right').css('display', 'none');
			$('.yet-down').css('display', 'inline-block');
		}
		else 
		{
			$('.yet_update_ul').css('display', 'none');
			$('.yet-right').css('display', 'inline-block');
			$('.yet-down').css('display', 'none');
		}
	}

	// 업데이트 완료 리스트 show hide
	function updateList() {
		if ($(".update_ul").css("display") == "none")
		{
			$('.update_ul').css('display', 'block');
			$('.ok-right').css('display', 'none');
			$('.ok-down').css('display', 'inline-block');
		}
		else 
		{
			$('.update_ul').css('display', 'none');
			$('.ok-right').css('display', 'inline-block');
			$('.ok-down').css('display', 'none');
		}
	}	
	/* ---- 업데이트 관련 [끝] -------------------------------------------------------------------- */

</script>
