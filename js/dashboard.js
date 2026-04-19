// Dashboard - Fetch and display data from PHP API

document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
    checkLoginStatus();
});

function loadDashboardData() {
    fetch('api/get-stats.php?action=dashboard')
        .then(response => response.json())
        .then(data => {
            if(data.error) {
                console.error('Error:', data.error);
                return;
            }
            
            // Update statistics cards
            document.getElementById('totalPopulation').textContent = formatNumber(data.demographics.total_population);
            document.getElementById('totalHouseholds').textContent = formatNumber(data.demographics.total_households);
            document.getElementById('activeOfficials').textContent = data.active_officials;
            
            // Update barangay info
            document.getElementById('landArea').textContent = data.demographics.total_land_area_sqkm + ' sq km';
            document.getElementById('distancePoblacion').textContent = data.demographics.distance_from_poblacion_km + ' km';
            
            // Update gender chart
            document.getElementById('maleCount').textContent = data.demographics.male_population;
            document.getElementById('femaleCount').textContent = data.demographics.female_population;
            document.getElementById('maleBar').style.width = (data.demographics.male_population / 10) + '%';
            document.getElementById('femaleBar').style.width = (data.demographics.female_population / 10) + '%';
            
            // Update purok list
            let purokHTML = '';
            data.puroks.forEach(purok => {
                purokHTML += `
                    <div class="purok-item">
                        <div class="purok-name">${purok.purok_name}</div>
                        <div class="purok-count">${purok.households} households</div>
                    </div>
                `;
            });
            purokHTML += `
                <div class="purok-item total">
                    <div class="purok-name"><strong>Total</strong></div>
                    <div class="purok-count"><strong>${data.demographics.total_households} households</strong></div>
                </div>
            `;
            document.getElementById('purokList').innerHTML = purokHTML;
            
            // Update age distribution table
            let ageHTML = '';
            data.age_distribution.forEach(age => {
                ageHTML += `
                    <tr>
                        <td>${age.age_range}</td>
                        <td>${age.female_count}</td>
                        <td>${age.male_count}</td>
                        <td><strong>${age.total_count}</strong></td>
                    </tr>
                `;
            });
            document.getElementById('ageTable').innerHTML = ageHTML;
            
            // Update organizations
            let orgHTML = '';
            data.organizations.forEach(org => {
                orgHTML += `
                    <div class="org-item">
                        <div class="org-name">${org.org_name}</div>
                        <div class="org-members">${org.member_count} members</div>
                    </div>
                `;
            });
            document.getElementById('organizationsList').innerHTML = orgHTML;
            
            // Update infrastructure
            let infraHTML = '';
            data.infrastructure.forEach(infra => {
                let icon = 'building';
                if(infra.facility_type.toLowerCase().includes('court')) icon = 'basketball-ball';
                else if(infra.facility_type.toLowerCase().includes('hall')) icon = 'building';
                else if(infra.facility_type.toLowerCase().includes('school')) icon = 'school';
                else if(infra.facility_type.toLowerCase().includes('health')) icon = 'hospital';
                else if(infra.facility_type.toLowerCase().includes('church')) icon = 'church';
                else if(infra.facility_type.toLowerCase().includes('evacuation')) icon = 'warehouse';
                
                infraHTML += `
                    <div class="infra-item">
                        <i class="fas fa-${icon}"></i>
                        <div>
                            <strong>${infra.facility_type}</strong>
                            <span>${infra.quantity}</span>
                        </div>
                    </div>
                `;
            });
            document.getElementById('infrastructureGrid').innerHTML = infraHTML;
        })
        .catch(error => {
            console.error('Error loading dashboard:', error);
        });
}

function checkLoginStatus() {
    const formData = new FormData();
    formData.append('action', 'check');
    
    fetch('api/auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(!data.logged_in) {
            window.location.href = 'login.html';
        } else {
            document.getElementById('userName').textContent = data.user.username;
            document.getElementById('userFullName').textContent = data.user.full_name;
            document.getElementById('userRole').textContent = data.user.role;
        }
    })
    .catch(error => {
        console.error('Error checking login:', error);
    });
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
