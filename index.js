document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector(".cv-form");
    
    if (!form) return; 
    
    form.addEventListener("submit", function(e) {
        let isValid = true;
        let errors = [];
        
        const name = document.querySelector("[name='name']").value.trim();
        const email = document.querySelector("[name='email']").value.trim();
        const technical_skills = document.querySelector("[name='technical_skills']").value.trim();
        const phone = document.querySelector("[name='phone']").value.trim();
        
    
        if (name.length < 3) {
            errors.push("Name must be at least 3 characters long.");
            isValid = false;
        }
        

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            errors.push("Please enter a valid email address.");
            isValid = false;
        }
        
        if (technical_skills.length < 3) {
            errors.push("Please enter at least one technical skill.");
            isValid = false;
        }
        
        if (phone.length > 0 && phone.length < 7) {
            errors.push("Please enter a valid phone number.");
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            alert("Please fix the following errors:\n\n• " + errors.join("\n• "));
        }
    });
});