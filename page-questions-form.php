<?php
/*
Template Name: Questions Form Template
*/

// Handle form submission
if ($_POST && isset($_POST['submit_answers'])) {
    // Database connection
    global $wpdb;
    
    // Get WordPress database connection details
    $host = DB_HOST;
    $username = DB_USER;
    $password = DB_PASSWORD;
    $database = 'anomalyme'; // Your specified database name
    
    // Create MySQLi connection
    $conn = new mysqli($host, $username, $password, $database);
    
    // Check connection
    if ($conn->connect_error) {
        $error_message = "Connection failed: " . $conn->connect_error;
    } else {
        // Sanitize input data
        $name = $conn->real_escape_string($_POST['user_name']);
        $email = $conn->real_escape_string($_POST['user_email']);
        $question1 = $conn->real_escape_string($_POST['question1']);
        $question2 = $conn->real_escape_string($_POST['question2']);
        $question3 = $conn->real_escape_string($_POST['question3']);
        $question4 = $conn->real_escape_string($_POST['question4']);
        $question5 = $conn->real_escape_string($_POST['question5']);
        
        // Insert data into database
        $sql = "INSERT INTO questions_answers (name, email, question1, question2, question3, question4, question5, created_at) 
                VALUES ('$name', '$email', '$question1', '$question2', '$question3', '$question4', '$question5', NOW())";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Form Submit successfully!";
            $show_download = true;
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
        
        $conn->close();
    }
}

get_header(); ?>

<style>
/* Simple, clean styling */
.form-container {
    max-width: 800px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
}

.form-step {
    display: none;
}

.form-step.active {
    display: block;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

.form-group input[type="text"],
.form-group input[type="email"] {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    box-sizing: border-box;
}

.form-group input:focus {
    border-color: #007cba;
    outline: none;
}

.btn {
    background: #007cba;
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 20px;
}

.btn:hover {
    background: #005a87;
}

.btn-download {
    background: #28a745;
    color: white;
    padding: 15px 40px;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
    font-size: 18px;
    margin-top: 20px;
}

.btn-download:hover {
    background: #1e7e34;
    color: white;
}

/* Accordion Styles */
.accordion {
    margin-bottom: 20px;
}

.accordion-item {
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-bottom: 10px;
}

.accordion-header {
    background: #f8f9fa;
    padding: 15px;
    cursor: pointer;
    font-weight: bold;
    border-radius: 5px;
    transition: background 0.3s;
}

.accordion-header:hover {
    background: #e9ecef;
}

.accordion-header.active {
    background: #007cba;
    color: white;
}

.accordion-content {
    display: none;
    padding: 20px;
    background: white;
}

.accordion-content.active {
    display: block;
}

.radio-group {
    margin: 10px 0;
}

.radio-group label {
    font-weight: normal;
    margin-left: 10px;
    cursor: pointer;
}

.radio-group input[type="radio"] {
    margin-right: 8px;
}

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

.step-indicator {
    text-align: center;
    margin-bottom: 30px;
}

.step-indicator span {
    display: inline-block;
    width: 30px;
    height: 30px;
    line-height: 30px;
    border-radius: 50%;
    background: #ddd;
    color: #666;
    margin: 0 10px;
    font-weight: bold;
}

.step-indicator span.active {
    background: #007cba;
    color: white;
}

.step-indicator span.completed {
    background: #28a745;
    color: white;
}
</style>

<div class="form-container">
    <?php if (isset($success_message)): ?>
    <div class="success-message"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
    <div class="error-message"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (isset($show_download) && $show_download): ?>
    <div style="text-align: center;">
        <h2>Thank You!</h2>
        <p>Your responses have been saved successfully.</p>
        <a href="<?php echo wp_upload_dir()['baseurl']; ?>/demo.pdf" class="btn-download" download="demo.pdf">
            Download PDF
        </a>
    </div>
    <?php else: ?>

    <div class="step-indicator">
        <span id="step1-indicator" class="active">1</span>
        <span id="step2-indicator">2</span>
        <span id="step3-indicator">3</span>
    </div>

    <form method="POST" id="mainForm">
        <!-- Step 1: User Information -->
        <div class="form-step active" id="step1">
            <h2>Step 1: Your Information</h2>
            <div class="form-group">
                <label for="user_name">Name:</label>
                <input type="text" id="user_name" name="user_name" required>
            </div>
            <div class="form-group">
                <label for="user_email">Email:</label>
                <input type="email" id="user_email" name="user_email" required>
            </div>
            <button type="button" class="btn" onclick="nextStep(1)">Next</button>
        </div>

        <!-- Step 2: Questions -->
        <div class="form-step" id="step2">
            <h2>Step 2: Answer Questions</h2>

            <div class="accordion">
                <!-- Question 1 -->
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion(1)">
                        Question 1: What is your primary goal?
                    </div>
                    <div class="accordion-content" id="accordion1">
                        <div class="radio-group">
                            <input type="radio" id="q1_a" name="question1" value="Career Growth" required>
                            <label for="q1_a">Career Growth</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q1_b" name="question1" value="Personal Development">
                            <label for="q1_b">Personal Development</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q1_c" name="question1" value="Financial Independence">
                            <label for="q1_c">Financial Independence</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q1_d" name="question1" value="Work-Life Balance">
                            <label for="q1_d">Work-Life Balance</label>
                        </div>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion(2)">
                        Question 2: How do you prefer to learn?
                    </div>
                    <div class="accordion-content" id="accordion2">
                        <div class="radio-group">
                            <input type="radio" id="q2_a" name="question2" value="Visual Learning" required>
                            <label for="q2_a">Visual Learning</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q2_b" name="question2" value="Hands-on Experience">
                            <label for="q2_b">Hands-on Experience</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q2_c" name="question2" value="Reading & Research">
                            <label for="q2_c">Reading & Research</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q2_d" name="question2" value="Group Discussions">
                            <label for="q2_d">Group Discussions</label>
                        </div>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion(3)">
                        Question 3: What motivates you most?
                    </div>
                    <div class="accordion-content" id="accordion3">
                        <div class="radio-group">
                            <input type="radio" id="q3_a" name="question3" value="Recognition" required>
                            <label for="q3_a">Recognition</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q3_b" name="question3" value="Challenge">
                            <label for="q3_b">Challenge</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q3_c" name="question3" value="Impact">
                            <label for="q3_c">Impact</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q3_d" name="question3" value="Autonomy">
                            <label for="q3_d">Autonomy</label>
                        </div>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion(4)">
                        Question 4: How do you handle stress?
                    </div>
                    <div class="accordion-content" id="accordion4">
                        <div class="radio-group">
                            <input type="radio" id="q4_a" name="question4" value="Exercise" required>
                            <label for="q4_a">Exercise</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q4_b" name="question4" value="Meditation">
                            <label for="q4_b">Meditation</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q4_c" name="question4" value="Social Support">
                            <label for="q4_c">Social Support</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q4_d" name="question4" value="Time Management">
                            <label for="q4_d">Time Management</label>
                        </div>
                    </div>
                </div>

                <!-- Question 5 -->
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion(5)">
                        Question 5: What's your ideal work environment?
                    </div>
                    <div class="accordion-content" id="accordion5">
                        <div class="radio-group">
                            <input type="radio" id="q5_a" name="question5" value="Remote Work" required>
                            <label for="q5_a">Remote Work</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q5_b" name="question5" value="Office Environment">
                            <label for="q5_b">Office Environment</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q5_c" name="question5" value="Hybrid Model">
                            <label for="q5_c">Hybrid Model</label>
                        </div>
                        <div class="radio-group">
                            <input type="radio" id="q5_d" name="question5" value="Co-working Space">
                            <label for="q5_d">Co-working Space</label>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn" onclick="prevStep(2)"
                style="background: #6c757d; margin-right: 10px;">Previous</button>
            <button type="button" class="btn" onclick="nextStep(2)">Next</button>
        </div>

        <!-- Step 3: Review and Submit -->
        <div class="form-step" id="step3">
            <h2>Step 3: Review & Submit</h2>
            <div id="review-content">
                <p><strong>Name:</strong> <span id="review-name"></span></p>
                <p><strong>Email:</strong> <span id="review-email"></span></p>
                <div id="review-answers"></div>
            </div>

            <!-- Hidden fields to store data -->
            <input type="hidden" name="user_name" id="hidden_name">
            <input type="hidden" name="user_email" id="hidden_email">

            <button type="button" class="btn" onclick="prevStep(3)"
                style="background: #6c757d; margin-right: 10px;">Previous</button>
            <button type="submit" name="submit_answers" class="btn">Submit Answers</button>
        </div>
    </form>
    <?php endif; ?>
</div>

<script>
// JavaScript for form steps and accordion functionality
let currentStep = 1;

function nextStep(step) {
    if (step === 1) {
        // Validate Step 1
        const name = document.getElementById('user_name').value;
        const email = document.getElementById('user_email').value;

        if (!name || !email) {
            alert('Please fill in all fields');
            return;
        }

        // Move to step 2
        document.getElementById('step1').classList.remove('active');
        document.getElementById('step2').classList.add('active');
        document.getElementById('step1-indicator').classList.remove('active');
        document.getElementById('step1-indicator').classList.add('completed');
        document.getElementById('step2-indicator').classList.add('active');
        currentStep = 2;

    } else if (step === 2) {
        // Validate Step 2 - check all questions are answered
        const questions = ['question1', 'question2', 'question3', 'question4', 'question5'];
        let allAnswered = true;

        for (let question of questions) {
            const radioButtons = document.getElementsByName(question);
            let questionAnswered = false;

            for (let radio of radioButtons) {
                if (radio.checked) {
                    questionAnswered = true;
                    break;
                }
            }

            if (!questionAnswered) {
                allAnswered = false;
                break;
            }
        }

        if (!allAnswered) {
            alert('Please answer all questions');
            return;
        }

        // Populate review section
        populateReview();

        // Move to step 3
        document.getElementById('step2').classList.remove('active');
        document.getElementById('step3').classList.add('active');
        document.getElementById('step2-indicator').classList.remove('active');
        document.getElementById('step2-indicator').classList.add('completed');
        document.getElementById('step3-indicator').classList.add('active');
        currentStep = 3;
    }
}

function prevStep(step) {
    if (step === 2) {
        // Go back to step 1
        document.getElementById('step2').classList.remove('active');
        document.getElementById('step1').classList.add('active');
        document.getElementById('step2-indicator').classList.remove('active');
        document.getElementById('step1-indicator').classList.remove('completed');
        document.getElementById('step1-indicator').classList.add('active');
        currentStep = 1;

    } else if (step === 3) {
        // Go back to step 2
        document.getElementById('step3').classList.remove('active');
        document.getElementById('step2').classList.add('active');
        document.getElementById('step3-indicator').classList.remove('active');
        document.getElementById('step2-indicator').classList.remove('completed');
        document.getElementById('step2-indicator').classList.add('active');
        currentStep = 2;
    }
}

function toggleAccordion(questionNumber) {
    const content = document.getElementById('accordion' + questionNumber);
    const header = content.previousElementSibling;

    // Close all other accordions
    for (let i = 1; i <= 5; i++) {
        if (i !== questionNumber) {
            document.getElementById('accordion' + i).classList.remove('active');
            document.getElementById('accordion' + i).previousElementSibling.classList.remove('active');
        }
    }

    // Toggle current accordion
    content.classList.toggle('active');
    header.classList.toggle('active');
}

function populateReview() {
    // Get user info
    const name = document.getElementById('user_name').value;
    const email = document.getElementById('user_email').value;

    // Update review section
    document.getElementById('review-name').textContent = name;
    document.getElementById('review-email').textContent = email;

    // Update hidden fields
    document.getElementById('hidden_name').value = name;
    document.getElementById('hidden_email').value = email;

    // Get selected answers
    const questions = [
        'What is your primary goal?',
        'How do you prefer to learn?',
        'What motivates you most?',
        'How do you handle stress?',
        'What\'s your ideal work environment?'
    ];

    let answersHtml = '<h3>Your Answers:</h3>';

    for (let i = 1; i <= 5; i++) {
        const radioButtons = document.getElementsByName('question' + i);
        let selectedAnswer = '';

        for (let radio of radioButtons) {
            if (radio.checked) {
                selectedAnswer = radio.value;
                break;
            }
        }

        answersHtml += '<p><strong>' + questions[i - 1] + '</strong><br>' + selectedAnswer + '</p>';
    }

    document.getElementById('review-answers').innerHTML = answersHtml;
}

// Auto-open first accordion when step 2 loads
document.addEventListener('DOMContentLoaded', function() {
    // This will be called when the page loads
});
</script>

<?php get_footer(); ?>