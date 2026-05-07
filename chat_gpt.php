<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>개발자 소개 페이지</title>
<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
  }
  #container {
    max-width: 800px;
    margin: 50px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }
  #profile-image {
    max-width: 200px;
    border-radius: 50%;
  }
  .project {
    margin-bottom: 20px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    cursor: pointer;
    opacity: 1;
    transition: opacity 0.3s ease-in-out;
  }
  .project:hover {
    background-color: #f0f0f0;
  }
  .project.fade-out {
    opacity: 0;
  }
</style>
</head>
<body>
<div id="container">
  <img id="profile-image" src="profile.jpg" alt="프로필 사진">
  <h1>홍길동</h1>
  <p>안녕하세요! 저는 웹 개발자입니다. JavaScript와 HTML/CSS를 주로 다루고 있습니다. 현재는 프론트엔드 개발에 흥미를 두고 있습니다.</p>
  <h2>기술 스택</h2>
  <ul>
    <li>HTML</li>
    <li>CSS</li>
    <li>JavaScript</li>
    <li>React</li>
    <li>Node.js</li>
  </ul>
  <h2>프로젝트</h2>
  <div class="project" onclick="fadeAndRedirect('project1.html')">
    <h3>프로젝트 1</h3>
    <p>이 프로젝트는 HTML/CSS를 사용하여 만든 정적 웹사이트입니다.</p>
  </div>
  <div class="project" onclick="fadeAndRedirect('project2.html')">
    <h3>프로젝트 2</h3>
    <p>이 프로젝트는 React를 사용하여 만든 웹 애플리케이션입니다.</p>
  </div>
</div>
<script>
  function fadeAndRedirect(url) {
    const projects = document.querySelectorAll('.project');
    projects.forEach(project => {
      project.classList.add('fade-out');
    });
    setTimeout(() => {
      window.location.href = url;
    }, 300);
  }
</script>
</body>
</html>