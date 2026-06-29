
function getInputData() {

    const fullName = document.getElementById("fullname").value.trim();
    const year = document.getElementById("year").value.trim();
    const course = document.getElementById("course").value.trim();
    const keyInput = document.getElementById("key").value.trim();
    const errorElement = document.getElementById("error");

    errorElement.textContent = "";


    if (!fullName || !year || !course || !keyInput) {
        errorElement.textContent = "All fields are required.";
        return null;
    }

    const key = parseInt(keyInput);

    if (isNaN(key) || key < 1 || key > 25) {
        errorElement.textContent = "Key must be a number between 1 and 25.";
        return null;
    }

  
    const combinedText = 
        `${fullName.toUpperCase()} | ${year} | ${course.toUpperCase()}`;

    return {
        text: combinedText,
        key: key
    };
}


// Caesar Cipher Core Function
function caesarCipher(text, key, mode) {

    let result = "";

    for (let i = 0; i < text.length; i++) {

        let char = text[i];

   
        if (char >= "A" && char <= "Z") {

            let charCode = char.charCodeAt(0) - 65;

            if (mode === "encrypt") {
                charCode = (charCode + key) % 26;     // E = (X + N) % 26
            } else {
                charCode = (charCode - key + 26) % 26; // D = (X - N) % 26
            }

            result += String.fromCharCode(charCode + 65);

        } else {
            
            result += char;
        }
    }

    return result;
}



function encryptText() {

    const data = getInputData();
    if (!data) return;

    const encrypted = caesarCipher(data.text, data.key, "encrypt");

    document.getElementById("combinedText").textContent = data.text;
    document.getElementById("resultText").textContent = encrypted;
}


// Decrypt Button Function
function decryptText() {

    const data = getInputData();
    if (!data) return;

    const decrypted = caesarCipher(data.text, data.key, "decrypt");

    document.getElementById("combinedText").textContent = data.text;
    document.getElementById("resultText").textContent = decrypted;
}


// Clear All Fields
function clearFields() {

    document.getElementById("fullname").value = "";
    document.getElementById("year").value = "";
    document.getElementById("course").value = "";
    document.getElementById("key").value = "";

    document.getElementById("combinedText").textContent = "";
    document.getElementById("resultText").textContent = "";
    document.getElementById("error").textContent = "";
}
