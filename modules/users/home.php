<!-- Homepage Feed - Simplified Single Section -->

<div class="homepage-feed">
    <div class="container-mobile">
        
        <!-- Search Bar -->
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="feedSearch" placeholder="Search all...." class="search-input">
            </div>
        </div>

        <!-- Feed Title -->
        <div class="feed-header">
            <h2 class="feed-title">
                <i class="fas fa-home"></i>
                What's Happening
            </h2>
        </div>

        <!-- Feed Cards -->
        <div class="feed-cards-list">
            
            <!-- Resource Card 1 -->
            <div class="feed-card card-resource" data-category="resource">
                <div class="card-content">
                    <div class="card-top">
                        <h3 class="card-title">Free Bottled Water</h3>
                        <span class="label-badge label-available">Available</span>
                    </div>
                    <p class="card-desc">Clean drinking water available for distribution. First come, first served.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-landmark"></i> Barangay Hall
                        </span>
                        <span class="card-time">5 mins ago</span>
                    </div>
                    <button class="btn-card-action" onclick="openFeedModal('resource1')">
                        See Details
                    </button>
                </div>
            </div>

            <!-- Alert Card 1 -->
            <div class="feed-card card-alert" data-category="alert">
                <div class="card-content">
                    <div class="card-top">
                        <h3 class="card-title">Flood Warning - Zone 3</h3>
                        <span class="label-badge label-urgent">URGENT</span>
                    </div>
                    <p class="card-desc">Heavy rainfall expected. Residents in low-lying areas should prepare.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-exclamation-triangle"></i> Weather Alert
                        </span>
                        <span class="card-time">10 mins ago</span>
                    </div>
                    <button class="btn-card-action btn-alert" onclick="openFeedModal('alert1')">
                        See Details
                    </button>
                </div>
            </div>

            <!-- Resource Card 2 -->
            <div class="feed-card card-resource" data-category="resource">
                <div class="card-content">
                    <div class="card-top">
                        <h3 class="card-title">Relief Goods Package</h3>
                        <span class="label-badge label-pending">Pending</span>
                    </div>
                    <p class="card-desc">Food packs with rice, canned goods, and instant noodles. Schedule TBA.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-hands-helping"></i> DSWD Office
                        </span>
                        <span class="card-time">15 mins ago</span>
                    </div>
                    <button class="btn-card-action" onclick="openFeedModal('resource2')">
                        See Details
                    </button>
                </div>
            </div>

            <!-- Announcement Card 1 -->
            <div class="feed-card card-announcement" data-category="announcement">
                <div class="card-content">
                    <div class="card-top">
                        <div class="announcement-icon-inline">
                            <i class="fas fa-broom"></i>
                        </div>
                        <h3 class="card-title">Clean-up Drive - Oct 25</h3>
                    </div>
                    <p class="card-desc">Join us for community clean-up this Saturday at 7 AM. Bring gloves and trash bags.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-calendar"></i> Oct 25, 2024
                        </span>
                        <span class="card-time">1 hour ago</span>
                    </div>
                    <button class="btn-card-action btn-announcement" onclick="openFeedModal('announcement1')">
                        Read More
                    </button>
                </div>
            </div>

            <!-- Resource Card 3 -->
            <div class="feed-card card-resource" data-category="resource">
                <div class="card-content">
                    <div class="card-top">
                        <h3 class="card-title">Medical Supplies Kit</h3>
                        <span class="label-badge label-claimed">Claimed</span>
                    </div>
                    <p class="card-desc">Basic first aid supplies including bandages and antiseptics. Limited stock.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-hospital"></i> Health Center
                        </span>
                        <span class="card-time">2 hours ago</span>
                    </div>
                    <button class="btn-card-action" onclick="openFeedModal('resource3')">
                        See Details
                    </button>
                </div>
            </div>

            <!-- Alert Card 2 -->
            <div class="feed-card card-alert" data-category="alert">
                <div class="card-content">
                    <div class="card-top">
                        <h3 class="card-title">Road Closure - Main Street</h3>
                        <span class="label-badge label-warning">WARNING</span>
                    </div>
                    <p class="card-desc">Main street closed for repairs 8 AM - 5 PM. Use alternate routes.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-road"></i> Traffic Advisory
                        </span>
                        <span class="card-time">3 hours ago</span>
                    </div>
                    <button class="btn-card-action btn-alert" onclick="openFeedModal('alert2')">
                        See Details
                    </button>
                </div>
            </div>

            <!-- Announcement Card 2 -->
            <div class="feed-card card-announcement" data-category="announcement">
                <div class="card-content">
                    <div class="card-top">
                        <div class="announcement-icon-inline">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h3 class="card-title">Free Health Check-up</h3>
                    </div>
                    <p class="card-desc">Free medical check-up on October 28 at Health Center. First 50 residents only.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-calendar"></i> Oct 28, 2024
                        </span>
                        <span class="card-time">4 hours ago</span>
                    </div>
                    <button class="btn-card-action btn-announcement" onclick="openFeedModal('announcement2')">
                        Read More
                    </button>
                </div>
            </div>

            <!-- Resource Card 4 -->
            <div class="feed-card card-resource" data-category="resource">
                <div class="card-content">
                    <div class="card-top">
                        <h3 class="card-title">School Supplies Bundle</h3>
                        <span class="label-badge label-available">Available</span>
                    </div>
                    <p class="card-desc">Notebooks, pens, pencils for elementary students. Available at barangay office.</p>
                    <div class="card-bottom">
                        <span class="card-meta">
                            <i class="fas fa-graduation-cap"></i> Education Dept
                        </span>
                        <span class="card-time">5 hours ago</span>
                    </div>
                    <button class="btn-card-action" onclick="openFeedModal('resource4')">
                        See Details
                    </button>
                </div>
            </div>

        </div>

        <!-- Empty State (hidden by default) -->
        <div class="empty-feed" style="display: none;">
            <i class="fas fa-inbox empty-icon"></i>
            <p>No results found</p>
        </div>

    </div>
</div>

<!-- Modal -->
<div id="feedModal" class="feed-modal" onclick="closeModalOverlay(event)">
    <div class="modal-box">
        <button class="modal-close-btn" onclick="closeFeedModal()">
            <i class="fas fa-times"></i>
        </button>
        <div id="modalContent"></div>
    </div>
</div>

<script>
// Search Functionality
document.getElementById('feedSearch')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.feed-card');
    let hasResults = false;
    
    cards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const desc = card.querySelector('.card-desc').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || desc.includes(searchTerm)) {
            card.style.display = 'block';
            hasResults = true;
        } else {
            card.style.display = 'none';
        }
    });
    
    document.querySelector('.empty-feed').style.display = hasResults ? 'none' : 'flex';
});

// Modal Data
const feedData = {
    resource1: {
        type: 'resource',
        title: 'Free Bottled Water',
        status: 'Available',
        description: 'Clean drinking water is now available for all residents. Pick up at Barangay Hall from 8 AM - 5 PM daily. Limited to 2 gallons per household. Please bring your own container if possible.',
        postedBy: 'Barangay Hall',
        contact: '+63 912 345 6789'
    },
    resource2: {
        type: 'resource',
        title: 'Relief Goods Package',
        status: 'Pending',
        description: 'Food packs containing rice, canned goods, and instant noodles. Distribution schedule will be announced soon. Please prepare valid ID and barangay clearance.',
        postedBy: 'DSWD Office',
        contact: '+63 917 123 4567'
    },
    resource3: {
        type: 'resource',
        title: 'Medical Supplies Kit',
        status: 'Claimed',
        description: 'Basic first aid supplies including bandages, antiseptics, and pain relievers. Currently claimed but will be available again next week.',
        postedBy: 'Health Center',
        contact: '+63 918 765 4321'
    },
    resource4: {
        type: 'resource',
        title: 'School Supplies Bundle',
        status: 'Available',
        description: 'Notebooks, pens, pencils, and other school essentials for elementary students. Available at the barangay office during office hours.',
        postedBy: 'Education Department',
        contact: '+63 919 876 5432'
    },
    alert1: {
        type: 'alert',
        title: 'Flood Warning - Zone 3',
        level: 'URGENT',
        description: 'PAGASA has issued a heavy rainfall warning. Residents in Zone 3, especially near the creek, should prepare for possible flooding.\n\nPrecautions:\n• Move valuables to higher ground\n• Prepare emergency bags\n• Evacuation center open at Barangay Hall\n\nFor emergencies, call 911',
        category: 'Weather Alert'
    },
    alert2: {
        type: 'alert',
        title: 'Road Closure - Main Street',
        level: 'WARNING',
        description: 'Main Street closed Oct 15-17 for emergency repairs between Zone 1 and Zone 2.\n\nAlternate Routes:\n• Barangay Road (recommended)\n• Market Street\n\nThank you for your patience.',
        category: 'Traffic Advisory'
    },
    announcement1: {
        type: 'announcement',
        title: 'Clean-up Drive - Oct 25',
        date: 'October 25, 2024',
        description: 'Join us for community clean-up!\n\n📅 October 25, 2024\n⏰ 7 AM - 12 NN\n📍 Barangay Hall\n\nBring: Gloves, mask, water bottle\nFree snacks for participants!'
    },
    announcement2: {
        type: 'announcement',
        title: 'Free Health Check-up',
        date: 'October 28, 2024',
        description: 'FREE medical consultation and health screening.\n\nServices:\n✓ Blood pressure\n✓ Blood sugar testing\n✓ General consultation\n✓ Free medicines\n\n📅 Oct 28, 2024\n⏰ 8 AM - 4 PM\n📍 Health Center'
    }
};

// Open Modal
function openFeedModal(id) {
    const data = feedData[id];
    if (!data) return;
    
    let content = '';
    
    if (data.type === 'resource') {
        const statusClass = data.status.toLowerCase();
        content = `
            <div class="modal-header">
                <span class="label-badge label-${statusClass}">${data.status}</span>
            </div>
            <h2 class="modal-title">${data.title}</h2>
            <div class="modal-meta">
                <span><i class="fas fa-user"></i> ${data.postedBy}</span>
            </div>
            <p class="modal-desc">${data.description}</p>
        `;
    } else if (data.type === 'alert') {
        content = `
            <div class="modal-header">
                <span class="label-badge label-${data.level.toLowerCase()}">${data.level}</span>
            </div>
            <h2 class="modal-title">${data.title}</h2>
            <div class="modal-meta">
                <span><i class="fas fa-bell"></i> ${data.category}</span>
            </div>
            <p class="modal-desc" style="white-space: pre-line;">${data.description}</p>
            <div class="modal-actions">
                <button class="btn-modal btn-share" onclick="shareContent('${data.title}')">
                    <i class="fas fa-share"></i> Share
                </button>
            </div>
        `;
    } else {
        content = `
            <div class="modal-header">
                <span class="label-badge label-info">${data.date}</span>
            </div>
            <h2 class="modal-title">${data.title}</h2>
            <p class="modal-desc" style="white-space: pre-line;">${data.description}</p>
            <div class="modal-actions">
                <button class="btn-modal btn-primary" onclick="addCalendar('${data.title}', '${data.date}')">
                    <i class="fas fa-calendar-plus"></i> Add to Calendar
                </button>
            </div>
        `;
    }
    
    document.getElementById('modalContent').innerHTML = content;
    document.getElementById('feedModal').classList.add('active');
    document.body.style.overflow = 'hidden';
    
    if (navigator.vibrate) navigator.vibrate(10);
}

// Close Modal
function closeFeedModal() {
    document.getElementById('feedModal').classList.remove('active');
    document.body.style.overflow = '';
}

function closeModalOverlay(e) {
    if (e.target.id === 'feedModal') {
        closeFeedModal();
    }
}

function shareContent(title) {
    if (navigator.share) {
        navigator.share({
            title: title,
            text: 'Check out this alert: ' + title,
            url: window.location.href
        }).catch(() => {
            alert('Content shared!');
        });
    } else {
        alert('Content shared!');
    }
}

function addCalendar(title, date) {
    alert('Added to calendar: ' + title + ' on ' + date);
    closeFeedModal();
}

// ESC key to close
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeFeedModal();
});
</script>