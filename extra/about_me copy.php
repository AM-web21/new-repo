<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Me</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #f5f5f5;
    }

    .header {
        text-align: center;
        padding: 20px;
        font-size: 28px;
        font-weight: bold;
    }

    .container {
        display: flex;
        height: calc(100vh - 80px);
    }

    /* LEFT SIDE */
    .left-panel {
        width: 30%;
        background: white;
        border-right: 2px solid #ddd;
        padding: 20px;
        overflow-y: auto;
    }

    .left-panel h3 {
        margin-top: 0;
    }

    .topic-item {
        padding: 10px;
        cursor: pointer;
        border-bottom: 1px solid #eee;
    }

    .topic-item:hover {
        background: #f0f0f0;
    }

    .add-btn {
        background: #007bff;
        color: white;
        padding: 8px 12px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        margin-bottom: 15px;
        font-size: 18px;
    }

    .add-btn:hover {
        background: #0056b3;
    }

    /* RIGHT SIDE */
    .right-panel {
        width: 70%;
        padding: 25px;
        background: #ffffff;
        overflow-y: auto;
    }

    .form-group {
        margin-bottom: 15px;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button.save-btn {
        padding: 10px 20px;
        background: green;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button.save-btn:hover {
        background: darkgreen;
    }

</style>
</head>

<body>

<div class="header">About Me</div>

<div class="container">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <button class="add-btn" id="addTopicBtn">+ Add Topic</button>

        <h3>Topics</h3>
        <div id="topicList"></div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel" id="rightPanel">
        <h2>Welcome!</h2>
        <p>Select a topic on the left or add a new one.</p>
    </div>

</div>

<script>
    let topics = [];

    const topicList = document.getElementById("topicList");
    const rightPanel = document.getElementById("rightPanel");

    // Show form when + button is clicked
    document.getElementById("addTopicBtn").onclick = function() {
        rightPanel.innerHTML = `
            <h2>Add New Topic</h2>

            <div class="form-group">
                <label>Topic Name</label>
                <input type="text" id="newTopicName">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea rows="5" id="newTopicDesc"></textarea>
            </div>

            <button class="save-btn" onclick="saveTopic()">Save</button>
        `;
    };

    // Save topic
    function saveTopic() {
        const name = document.getElementById("newTopicName").value.trim();
        const desc = document.getElementById("newTopicDesc").value.trim();

        if (!name || !desc) {
            alert("Please fill both fields");
            return;
        }

        const topic = { name, desc };
        topics.push(topic);

        renderTopics();
        showTopic(topic);
    }

    // Render left side list
    function renderTopics() {
        topicList.innerHTML = "";

        topics.forEach((topic, index) => {
            const div = document.createElement("div");
            div.className = "topic-item";
            div.textContent = topic.name;
            div.onclick = () => showTopic(topic);

            topicList.appendChild(div);
        });
    }

    // Show selected topic on right side
    function showTopic(topic) {
        rightPanel.innerHTML = `
            <h2>${topic.name}</h2>
            <p>${topic.desc}</p>
        `;
    }
</script>

</body>
</html>
