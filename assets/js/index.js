document.addEventListener('DOMContentLoaded', function() {
    const addProjectBtn = document.getElementById('add-project');
    const addSkillBtn = document.getElementById('add-skill');
    
    if (addProjectBtn) {
        addProjectBtn.addEventListener('click', function(e) {
            e.preventDefault();
      
            const projectGroup = document.createElement('div');
            projectGroup.style.marginBottom = '20px';
            projectGroup.style.paddingBottom = '15px';
            projectGroup.style.borderBottom = '1px solid rgba(255, 255, 255, 0.2)';
            
            const titleGroup = document.createElement('div');
            titleGroup.className = 'form-group';
            titleGroup.innerHTML = `
                <label for="p_title">Project Title :</label>
                <input type="text" name="project_title[]" required>
            `;
    
            const descGroup = document.createElement('div');
            descGroup.className = 'form-group';
            descGroup.innerHTML = `
                <label for="p_desc">Brief Description :</label>
                <textarea name="p_desc[]" rows="2" required></textarea>
            `;
            

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'add-btn';
            removeBtn.textContent = '✕ Remove Project';
            removeBtn.style.background = '#e74c3c';
            removeBtn.style.alignSelf = 'flex-start';
            
            removeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                projectGroup.remove();
            });
            
            projectGroup.appendChild(titleGroup);
            projectGroup.appendChild(descGroup);
            projectGroup.appendChild(removeBtn);

            addProjectBtn.parentNode.insertBefore(projectGroup, addProjectBtn);
        });
    }

    if (addSkillBtn) {
        addSkillBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const skillGroup = document.createElement('div');
            skillGroup.style.marginBottom = '15px';
            skillGroup.style.display = 'flex';
            skillGroup.style.gap = '10px';
            skillGroup.style.alignItems = 'flex-end';

            const skillInput = document.createElement('input');
            skillInput.type = 'text';
            skillInput.name = 'skills[]';
            skillInput.placeholder = 'e.g. PHP, JavaScript, React';
            skillInput.required = true;
            skillInput.style.flex = '1';
            skillInput.style.padding = '10px';
            skillInput.style.borderRadius = '5px';
            skillInput.style.border = 'none';
            
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.textContent = '✕';
            removeBtn.style.padding = '10px 15px';
            removeBtn.style.background = '#e74c3c';
            removeBtn.style.color = 'white';
            removeBtn.style.border = 'none';
            removeBtn.style.borderRadius = '5px';
            removeBtn.style.cursor = 'pointer';
            removeBtn.style.fontSize = '16px';
            
            removeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                skillGroup.remove();
            });
            
            skillGroup.appendChild(skillInput);
            skillGroup.appendChild(removeBtn);
            
            addSkillBtn.parentNode.insertBefore(skillGroup, addSkillBtn);
        });
    }
});

