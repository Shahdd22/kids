/**
 * Kids Programming Section - Main JavaScript
 * Handles gamification, drag-drop coding, games, and AJAX
 */

(function($) {
    'use strict';

    // Global Kids Configuration
    const KidsConfig = {
        baseUrl: '../../../backend',
        apiUrl: '../../../backend/api',
        avatars: [
            'avatar-1', 'avatar-2', 'avatar-3', 'avatar-4', 
            'avatar-5', 'avatar-6', 'avatar-7', 'avatar-8'
        ],
        levelThresholds: [0, 100, 250, 500, 1000, 2000, 3500, 5500, 8000, 12000],
        maxLevel: 10
    };

    // Avatar URLs mapping
    const avatarUrls = {
        'avatar-1': 'https://img.icons8.com/color/96/robot.png',
        'avatar-2': 'https://img.icons8.com/color/96/rocket--v1.png',
        'avatar-3': 'https://img.icons8.com/color/96/rocket.png',
        'avatar-4': 'https://img.icons8.com/color/96/astronaut.png',
        'avatar-5': 'https://img.icons8.com/color/96/alien.png',
        'avatar-6': 'https://img.icons8.com/color/96/ghost--v1.png',
        'avatar-7': 'https://img.icons8.com/color/96/rocket-launch.png',
        'avatar-8': 'https://img.icons8.com/color/96/bear.png'
    };

    // Default kids data (simulated)
    let kidsData = {
        id: null,
        name: 'Young Coder',
        avatar: 'avatar-1',
        xp: 0,
        level: 1,
        streak: 0,
        badges: [],
        completedLessons: []
    };

    // ==================== Profile Functions ====================
    
    // Load kids profile
    window.loadKidsProfile = function() {
        const savedData = localStorage.getItem('kidsData');
        if (savedData) {
            kidsData = JSON.parse(savedData);
            updateProfileUI();
        }
        return kidsData;
    };

    // Save kids profile
    window.saveKidsData = function() {
        localStorage.setItem('kidsData', JSON.stringify(kidsData));
        updateProfileUI();
    };

    // Update profile UI
    function updateProfileUI() {
        $('#userName').text(kidsData.name);
        $('#totalXp').text(kidsData.xp);
        
        const avatarUrl = avatarUrls[kidsData.avatar] || avatarUrls['avatar-1'];
        $('#userAvatar').attr('src', avatarUrl);
        
        // Update level display
        const levelBadge = $('.level-badge');
        if (levelBadge.length) {
            levelBadge.text('Level ' + kidsData.level);
        }
        
        // Update XP progress
        updateXPProgress();
    }

    // Calculate level from XP
    window.calculateLevel = function(xp) {
        for (let i = KidsConfig.levelThresholds.length - 1; i >= 0; i--) {
            if (xp >= KidsConfig.levelThresholds[i]) {
                return Math.min(i + 1, KidsConfig.maxLevel);
            }
        }
        return 1;
    };

    // Calculate XP to next level
    window.getXPToNextLevel = function() {
        const currentLevel = kidsData.level;
        if (currentLevel >= KidsConfig.maxLevel) return 0;
        
        const currentThreshold = KidsConfig.levelThresholds[currentLevel - 1] || 0;
        const nextThreshold = KidsConfig.levelThresholds[currentLevel];
        
        return nextThreshold - kidsData.xp;
    };

    // Update XP progress bar
    window.updateXPProgress = function() {
        const currentLevel = kidsData.level;
        if (currentLevel >= KidsConfig.maxLevel) {
            $('.xp-progress-bar .progress-fill').css('width', '100%');
            return;
        }
        
        const currentThreshold = KidsConfig.levelThresholds[currentLevel - 1] || 0;
        const nextThreshold = KidsConfig.levelThresholds[currentLevel];
        const levelXP = kidsData.xp - currentThreshold;
        const requiredXP = nextThreshold - currentThreshold;
        const percentage = (levelXP / requiredXP) * 100;
        
        $('.xp-progress-bar .progress-fill').css('width', percentage + '%');
    };

    // Add XP and show notification
    window.addXP = function(amount, reason) {
        kidsData.xp += amount;
        const oldLevel = kidsData.level;
        kidsData.level = calculateLevel(kidsData.xp);
        
        // Show XP notification
        showXPNotification(amount, reason);
        
        // Check for level up
        if (kidsData.level > oldLevel) {
            setTimeout(() => {
                showLevelUpNotification(kidsData.level);
            }, 2000);
        }
        
        // Check for badges
        checkBadges();
        
        saveKidsData();
    };

    // Show XP notification toast
    window.showXPNotification = function(amount, reason) {
        $('#xpAmount').text(amount);
        $('#xpReason').text(reason);
        
        const toast = $('#xpToast');
        toast.addClass('show');
        
        setTimeout(() => {
            toast.removeClass('show');
        }, 3000);
    };

    // Show level up notification
    window.showLevelUpNotification = function(newLevel) {
        const html = `
            <div class="modal fade" id="levelUpModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 25px; border: none;">
                        <div class="modal-body text-center p-5">
                            <div class="mb-4">
                                <i class="fas fa-trophy text-warning" style="font-size: 5rem;"></i>
                            </div>
                            <h2 class="fw-bold mb-3">🎉 Level Up! 🎉</h2>
                            <p class="lead">You reached Level ${newLevel}!</p>
                            <p class="text-muted">Keep learning to unlock more badges!</p>
                            <button class="btn btn-kids-primary btn-lg mt-3" data-bs-dismiss="modal">
                                Awesome!
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(html);
        $('#levelUpModal').modal('show');
        
        setTimeout(() => {
            $('#levelUpModal').remove();
        }, 5000);
    };

    // ==================== Badge System ====================
    
    // Check and award badges
    window.checkBadges = function() {
        const badges = [
            { id: 1, name: 'First Steps', condition: () => kidsData.completedLessons.length >= 1, xp: 0 },
            { id: 2, name: 'Code Explorer', condition: () => kidsData.completedLessons.length >= 5, xp: 50 },
            { id: 3, name: 'Block Builder', condition: () => kidsData.completedLessons.length >= 10, xp: 100 },
            { id: 4, name: 'Problem Solver', condition: () => kidsData.completedLessons.length >= 25, xp: 250 },
            { id: 5, name: 'Coding Wizard', condition: () => kidsData.completedLessons.length >= 50, xp: 500 }
        ];
        
        badges.forEach(badge => {
            if (badge.condition() && !kidsData.badges.includes(badge.id)) {
                kidsData.badges.push(badge.id);
                showBadgeNotification(badge);
            }
        });
    };

    // Show badge notification
    window.showBadgeNotification = function(badge) {
        const html = `
            <div class="modal fade" id="badgeModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 25px; border: none;">
                        <div class="modal-body text-center p-5">
                            <div class="mb-4">
                                <i class="fas fa-medal text-warning" style="font-size: 5rem;"></i>
                            </div>
                            <h2 class="fw-bold mb-3">🏆 Badge Earned! 🏆</h2>
                            <p class="lead">${badge.name}</p>
                            <button class="btn btn-kids-primary btn-lg mt-3" data-bs-dismiss="modal">
                                Cool!
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(html);
        $('#badgeModal').modal('show');
        
        setTimeout(() => {
            $('#badgeModal').remove();
        }, 5000);
    };

    // ==================== Drag & Drop Code Editor ====================
    
    window.initCodeEditor = function() {
        const blocks = $('.block-item');
        const codingArea = $('.coding-area');
        
        // Make blocks draggable
        blocks.draggable({
            helper: 'clone',
            revert: 'invalid',
            start: function(event, ui) {
                $(ui.helper).css('opacity', '0.8');
            }
        });
        
        // Make coding area droppable
        codingArea.droppable({
            accept: '.block-item',
            over: function(event, ui) {
                $(this).addClass('drag-over');
            },
            out: function(event, ui) {
                $(this).removeClass('drag-over');
            },
            drop: function(event, ui) {
                $(this).removeClass('drag-over');
                const blockType = $(ui.draggable).data('type');
                const blockText = $(ui.draggable).text().trim();
                addBlockToArea(blockType, blockText);
            }
        });
    };

    // Add block to coding area
    window.addBlockToArea = function(type, text) {
        const codingArea = $('.coding-area');
        const blockHtml = `
            <div class="code-block" data-type="${type}">
                <span class="block-type">${type}</span>
                <span class="block-text">${text}</span>
                <button class="remove-block"><i class="fas fa-times"></i></button>
            </div>
        `;
        codingArea.append(blockHtml);
        
        // Add remove functionality
        $('.code-block .remove-block').last().on('click', function() {
            $(this).parent().remove();
        });
    };

    // Run code simulation
    window.runCode = function() {
        const blocks = $('.code-block');
        const output = $('.output-console');
        output.html('');
        
        if (blocks.length === 0) {
            output.html('<span class="text-warning">Drag some blocks to the coding area first!</span>');
            return;
        }
        
        let outputText = '';
        
        blocks.each(function(index) {
            const type = $(this).data('type');
            const text = $(this).find('.block-text').text().trim();
            
            setTimeout(() => {
                switch(type) {
                    case 'print':
                        outputText += text + '\n';
                        break;
                    case 'move':
                        outputText += '→ Moving forward...\n';
                        break;
                    case 'repeat':
                        outputText += '🔄 Repeating...\n';
                        break;
                    case 'variable':
                        outputText += '📦 Variable set!\n';
                        break;
                }
                output.html(outputText);
                
                // If last block, add XP
                if (index === blocks.length - 1) {
                    setTimeout(() => {
                        addXP(15, 'Code Executed!');
                    }, 500);
                }
            }, index * 500);
        });
    };

    // ==================== Quiz System ====================
    
    window.initQuiz = function(quizData) {
        let currentQuestion = 0;
        let score = 0;
        
        window.nextQuestion = function() {
            currentQuestion++;
            if (currentQuestion < quizData.length) {
                showQuestion(currentQuestion);
            } else {
                showQuizResult(score, quizData.length);
            }
        };
        
        window.checkAnswer = function(option, isCorrect) {
            if (isCorrect) {
                score++;
                addXP(10, 'Correct Answer!');
                option.addClass('correct');
            } else {
                option.addClass('wrong');
            }
            
            // Disable all options
            $('.quiz-option').css('pointer-events', 'none');
            
            // Show next button
            setTimeout(() => {
                nextQuestion();
            }, 1500);
        };
        
        function showQuestion(index) {
            const q = quizData[index];
            $('#questionText').text(q.question);
            
            let optionsHtml = '';
            q.options.forEach((opt, i) => {
                optionsHtml += `
                    <div class="quiz-option" onclick="checkAnswer($(this), ${opt.correct})">
                        ${opt.text}
                    </div>
                `;
            });
            $('#quizOptions').html(optionsHtml);
        }
        
        function showQuizResult(score, total) {
            const percentage = (score / total) * 100;
            const xpEarned = Math.floor(percentage / 10);
            
            addXP(xpEarned, 'Quiz Completed!');
            
            $('#quizResult').html(`
                <div class="text-center">
                    <h3>${percentage >= 70 ? '🎉' : '💪'} Quiz Complete!</h3>
                    <p class="lead">You scored ${score} out of ${total}</p>
                    <p class="text-warning">+${xpEarned} XP</p>
                    <button class="btn btn-kids-primary" onclick="location.reload()">Try Again</button>
                </div>
            `);
        }
        
        // Start quiz
        showQuestion(0);
    };

    // ==================== Drag & Drop Answer Game ====================
    
    window.initDragAnswer = function(questions) {
        let currentQuestion = 0;
        let score = 0;
        
        function showQuestion(index) {
            if (index >= questions.length) {
                showResult();
                return;
            }
            
            const q = questions[index];
            $('#questionText').text(q.question);
            
            // Create draggable answers
            let answersHtml = '';
            q.answers.forEach(ans => {
                answersHtml += `
                    <div class="drag-answer" draggable="true" data-correct="${ans.correct}">
                        ${ans.text}
                    </div>
                `;
            });
            $('#answersContainer').html(answersHtml);
            
            // Reset drop zone
            $('#dropZone').html('<p class="text-muted mb-0">Drag the correct answer here!</p>').removeClass('filled');
            
            initDraggables();
        }
        
        function initDraggables() {
            $('.drag-answer').draggable({
                revert: 'invalid',
                start: function(event, ui) {
                    $(ui.helper).css('opacity', '0.8');
                }
            });
            
            $('#dropZone').droppable({
                accept: '.drag-answer',
                over: function(event, ui) {
                    $(this).addClass('drag-over');
                },
                out: function(event, ui) {
                    $(this).removeClass('drag-over');
                },
                drop: function(event, ui) {
                    $(this).removeClass('drag-over');
                    const isCorrect = $(ui.draggable).data('correct') === true;
                    
                    if (isCorrect) {
                        score++;
                        addXP(15, 'Correct!');
                        $('#dropZone').html('<div class="text-success fw-bold">✓ Correct!</div>').addClass('filled');
                    } else {
                        $('#dropZone').html('<div class="text-danger fw-bold">✗ Try Again!</div>').addClass('filled');
                    }
                    
                    $('.drag-answer').draggable('disable');
                    
                    setTimeout(() => {
                        currentQuestion++;
                        showQuestion(currentQuestion);
                    }, 1500);
                }
            });
        }
        
        function showResult() {
            const xpEarned = score * 15;
            addXP(xpEarned, 'Game Complete!');
            
            $('#gameResult').html(`
                <div class="text-center">
                    <h3>Game Over!</h3>
                    <p class="lead">You got ${score} out of ${questions.length} correct!</p>
                    <p class="text-warning">+${xpEarned} XP</p>
                    <button class="btn btn-kids-primary" onclick="location.reload()">Play Again</button>
                </div>
            `);
        }
        
        showQuestion(0);
    };

    // ==================== Match Game ====================
    
    window.initMatchGame = function(pairs) {
        let flipped = [];
        let matched = 0;
        let score = 0;
        
        function createCards() {
            const cards = [];
            pairs.forEach((pair, index) => {
                cards.push({ id: index, content: pair.code, type: 'code', answer: pair.output });
                cards.push({ id: index, content: pair.output, type: 'output', answer: pair.code });
            });
            
            // Shuffle
            cards.sort(() => Math.random() - 0.5);
            
            let html = '';
            cards.forEach(card => {
                html += `
                    <div class="match-card" data-id="${card.id}" data-type="${card.type}" data-answer="${card.answer}">
                        <div class="card-front">?</div>
                        <div class="card-back">${card.content}</div>
                    </div>
                `;
            });
            
            $('#matchContainer').html(html);
            
            $('.match-card').click(function() {
                if ($(this).hasClass('flipped') || flipped.length >= 2) return;
                
                $(this).addClass('flipped');
                flipped.push($(this));
                
                if (flipped.length === 2) {
                    checkMatch();
                }
            });
        }
        
        function checkMatch() {
            const card1 = flipped[0];
            const card2 = flipped[1];
            
            if (card1.data('id') === card2.data('id') && card1.data('type') !== card2.data('type')) {
                // Match!
                matched++;
                score += 10;
                addXP(10, 'Match Found!');
                flipped = [];
                
                if (matched === pairs.length) {
                    setTimeout(() => {
                        addXP(50, 'All Matches Found!');
                        showMatchResult(score);
                    }, 1000);
                }
            } else {
                // No match
                setTimeout(() => {
                    card1.removeClass('flipped');
                    card2.removeClass('flipped');
                    flipped = [];
                }, 1000);
            }
        }
        
        function showMatchResult(score) {
            $('#matchResult').html(`
                <div class="text-center">
                    <h3>🎉 Great Job!</h3>
                    <p class="lead">You matched all pairs!</p>
                    <p class="text-warning">+${score + 50} XP</p>
                    <button class="btn btn-kids-primary" onclick="location.reload()">Play Again</button>
                </div>
            `);
        }
        
        createCards();
    };

    // ==================== Avatar Selection ====================
    
    window.showAvatarPicker = function() {
        let html = '<div class="row g-2">';
        Object.keys(avatarUrls).forEach(key => {
            const isSelected = kidsData.avatar === key ? 'border-primary' : '';
            html += `
                <div class="col-3">
                    <img src="${avatarUrls[key]}" 
                         class="img-fluid p-2 rounded-circle cursor-pointer ${isSelected}" 
                         style="cursor: pointer; background: #f0f0f0;"
                         onclick="selectAvatar('${key}')">
                </div>
            `;
        });
        html += '</div>';
        
        $('#avatarPickerContent').html(html);
    };

    window.selectAvatar = function(avatarKey) {
        kidsData.avatar = avatarKey;
        saveKidsData();
        
        // Update display
        const avatarUrl = avatarUrls[avatarKey];
        $('#userAvatar').attr('src', avatarUrl);
        
        // Close modal
        $('#avatarModal').modal('hide');
    };

    // ==================== Lesson Completion ====================
    
    window.completeLesson = function(lessonId, xpReward) {
        if (!kidsData.completedLessons.includes(lessonId)) {
            kidsData.completedLessons.push(lessonId);
            addXP(xpReward, 'Lesson Complete!');
            saveKidsData();
        }
    };

    // ==================== API Functions (Simulated) ====================
    
    // Get kids profile from API
    window.getKidsProfileAPI = async function() {
        try {
            const response = await $.ajax({
                url: KidsConfig.apiUrl + '/kids-profile.php',
                type: 'GET',
                dataType: 'json'
            });
            return response;
        } catch (error) {
            console.log('Using local profile data');
            return kidsData;
        }
    };

    // Save kids progress
    window.saveKidsProgressAPI = async function(data) {
        try {
            await $.ajax({
                url: KidsConfig.apiUrl + '/kids-progress.php',
                type: 'POST',
                data: data,
                dataType: 'json'
            });
        } catch (error) {
            console.log('Progress saved locally');
        }
    };

    // ==================== Initialize on Document Ready ====================
    
    $(document).ready(function() {
        // Load saved profile
        loadKidsProfile();
        
        // Initialize code editor if on lesson page
        if ($('.coding-area').length) {
            initCodeEditor();
        }
        
        // Initialize drag-drop for answer game
        if ($('#answersContainer').length && typeof questions !== 'undefined') {
            initDragAnswer(questions);
        }
        
        // Initialize quiz if quiz container exists
        if ($('#quizOptions').length && typeof quizData !== 'undefined') {
            initQuiz(quizData);
        }
        
        // Initialize match game
        if ($('#matchContainer').length && typeof matchPairs !== 'undefined') {
            initMatchGame(matchPairs);
        }
        
        // Avatar picker
        if ($('#avatarPickerContent').length) {
            showAvatarPicker();
        }
    });

})(jQuery);
