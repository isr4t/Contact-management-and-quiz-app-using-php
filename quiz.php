<?php
// Terminal-Based Quiz Application


$scores = []; // Store all quiz scores

while (true) {
    echo "\n==== Quiz Application ====\n";
    echo "1. Start Quiz\n";
    echo "2. View Scores\n";
    echo "3. Exit\n";
    echo "Choose an option: ";

    $choice = trim(fgets(STDIN));

    if ($choice == "1") {
        echo "\n--- Starting Quiz ---\n";
        $score = 0;

        // Questions stored in array
        $questions = [
            [
                "question" => "What is the capital of France?",
                "options" => ["A) Paris", "B) London", "C) Rome", "D) Berlin"],
                "answer" => "A"
            ],
            [
                "question" => "Which language is mainly used for web development?",
                "options" => ["A) Python", "B) PHP", "C) C++", "D) Java"],
                "answer" => "B"
            ],
            [
                "question" => "What does HTML stand for?",
                "options" => ["A) Hyper Text Markup Language", "B) High Tech Modern Language", "C) Home Tool Markup Language", "D) Hyperlinks Text Management Logic"],
                "answer" => "A"
            ]
        ];

        foreach ($questions as $q) {
            echo "\n" . $q["question"] . "\n";
            foreach ($q["options"] as $opt) {
                echo $opt . "\n";
            }
            echo "Your answer (A/B/C/D): ";
            $answer = strtoupper(trim(fgets(STDIN)));

            if ($answer == $q["answer"]) {
                echo "✅ Correct!\n";
                $score++;
            } else {
                echo " Wrong! Correct answer: " . $q["answer"] . "\n";
            }
        }

        echo "\n Quiz Finished! Your Score: $score / " . count($questions) . "\n";
        $scores[] = $score;

    } elseif ($choice == "2") {
        echo "\n--- Previous Scores ---\n";
        if (empty($scores)) {
            echo "No scores recorded yet.\n";
        } else {
            $i = 1;
            foreach ($scores as $s) {
                echo "Attempt $i: $s / 3\n";
                $i++;
            }
        }

    } elseif ($choice == "3") {
        echo " Exiting the app. Goodbye!\n";
        break;

    } else {
        echo " Invalid choice. Please try again.\n";
    }
}
