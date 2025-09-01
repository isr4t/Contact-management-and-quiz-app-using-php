<?php
// Terminal-Based Contact Management App

$contacts = []; // Array to store contacts

while (true) {
    echo "\n==== Contact Management App ====\n";
    echo "1. Add Contact\n";
    echo "2. View Contacts\n";
    echo "3. Exit\n";
    echo "Choose an option: ";

    $choice = trim(fgets(STDIN));

    if ($choice == "1") {
        echo "\n--- Add New Contact ---\n";
        echo "Enter Name: ";
        $name = trim(fgets(STDIN));

        echo "Enter Phone Number: ";
        $phone = trim(fgets(STDIN));

        echo "Enter Email: ";
        $email = trim(fgets(STDIN));

        $contacts[] = [
            "name" => $name,
            "phone" => $phone,
            "email" => $email
        ];

        echo "✅ Contact added successfully!\n";

    } elseif ($choice == "2") {
        echo "\n--- Contact List ---\n";
        if (empty($contacts)) {
            echo "No contacts available.\n";
        } else {
            $i = 1;
            foreach ($contacts as $contact) {
                echo "$i. Name: {$contact['name']} | Phone: {$contact['phone']} | Email: {$contact['email']}\n";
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
