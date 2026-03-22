const readline = require("readline");

const rl = readline.createInterface({
    input: process.stdin,
    output: process.stdout
});

rl.question("Enter a password: ", function(password1) {
    rl.question("Enter the password again: ", function(password2) {
        if (password1.length < 8) {
            console.log("Password must be at least 8 characters long.");
        } else if (password1 !== password2) {
            console.log("Passwords do not match.");
        } else {
            console.log("Passwords matched!");
        }
        rl.close();
    });
});