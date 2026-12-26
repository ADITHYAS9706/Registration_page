
const form = document.getElementById("registrationForm");
const message = document.getElementById("message");
const submitButton = form.querySelector('button[type="submit"]');

form.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (!form.reportValidity()) {
        return;
    }

    const formData = new FormData(form);
    const submittedDetails = [
        ["Full Name", formData.get("name")],
        ["Email", formData.get("email")],
        ["Phone Number", formData.get("phone")],
        ["Date of Birth", formData.get("dob")],
        ["Gender", formData.get("gender")],
        ["Course", formData.get("course")],
    ];

    submitButton.disabled = true;
    submitButton.textContent = "Saving...";
    message.replaceChildren();
    message.className = "";

    try {
        const response = await fetch(form.action, {
            method: "POST",
            headers: { Accept: "application/json" },
            body: formData,
        });
        const result = await response.json();

        if (!response.ok) {
            const errorMessage = document.createElement("p");
            errorMessage.textContent = result.message || "The registration could not be saved.";
            message.append(errorMessage);

            if (Array.isArray(result.errors)) {
                const errorList = document.createElement("ul");
                for (const error of result.errors) {
                    const item = document.createElement("li");
                    item.textContent = error;
                    errorList.append(item);
                }
                message.append(errorList);
            }

            message.className = "message error";
            return;
        }

        const successMessage = document.createElement("p");
        successMessage.textContent = result.message;
        message.append(successMessage);

        const details = document.createElement("dl");
        details.className = "submitted-details";
        for (const [label, value] of submittedDetails) {
            const row = document.createElement("div");
            const term = document.createElement("dt");
            const description = document.createElement("dd");

            term.textContent = label;
            description.textContent = value;
            row.append(term, description);
            details.append(row);
        }
        message.append(details);
        message.className = "message success";
        form.reset();
    } catch (error) {
        console.error("Registration request failed:", error);
        const errorMessage = document.createElement("p");
        errorMessage.textContent = "Could not connect to the server. Check that PHP and MySQL are running, then try again.";
        message.append(errorMessage);
        message.className = "message error";
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = "Register";
    }
});
