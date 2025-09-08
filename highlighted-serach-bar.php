<?php
function add_project_search_assets() {
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'add_project_search_assets');

// Create simple shortcode
function project_search_filter() {
    return '
    <div class="search-dropdown-container" style="position: relative; display: inline-block; margin: 20px 0;">
        <div class="search-trigger" onclick="toggleSearch()" style="
            display: flex;
			align-items: center;
			width : 250px;
			gap: 10px;
			padding: 15px 20px;
			border-radius: 8px;
			cursor: pointer;
			transition: all 0.3s ease;
			user-select: none;
        ">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <span style="color: #6c757d;font-size: 16px;font-family: Bierstadt;">Search</span>
        </div>
        
        <div class="search-dropdown" id="searchDropdown" style="
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e9ecef;
            border-top: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        ">
            <input type="text" 
                   id="smoothSearchInput" 
                   placeholder="Type to search projects..." 
                   onkeyup="searchProjects(this.value)"
                   style="
                       width: 100%;
                       border: none;
                       padding: 15px 20px;
                       font-size: 16px;
                       outline: none;
                       border-radius: 0 0 8px 8px;
                       box-sizing: border-box;
                   ">
        </div>
    </div>
    
    <style>
    .search-trigger:hover {
        background: #e9ecef !important;
        border-color: #ced4da !important;
    }
    
    .search-dropdown.show {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
    }
    
    .search-dropdown input:focus {
        box-shadow: 0 0 0 3px rgba(0,123,255,0.25);
    }
    
    .highlight-match {
        border: 3px solid #E8AA00 !important;
        border-radius: 14px !important;
        box-shadow: 0 0 10px rgba(255,0,0,0.5) !important;
    }
    </style>
    
    <script>
    let searchOpen = false;
    
    function toggleSearch() {
        const dropdown = document.getElementById("searchDropdown");
        const input = document.getElementById("smoothSearchInput");
        
        if (!searchOpen) {
            dropdown.classList.add("show");
            searchOpen = true;
            setTimeout(() => {
                input.focus();
            }, 150);
        } else {
            dropdown.classList.remove("show");
            searchOpen = false;
            input.value = "";
            searchProjects(""); // Clear search when closing
        }
    }
    
    function searchProjects(searchValue) {
        var search = searchValue.toLowerCase().trim();
        
        // Always get all projects and clear highlights first
        var projects = document.querySelectorAll(".our-project, .type-our-project, .e-loop-item, [class*=\"project\"]");
        
        // Clear all highlights from all projects
        for(var i = 0; i < projects.length; i++) {
            projects[i].style.border = "";
            projects[i].style.boxShadow = "";
            projects[i].style.borderRadius = "";
        }
        
        // Only add highlights if search has content
        if(search.length > 0) {
            for(var j = 0; j < projects.length; j++) {
                var projectText = projects[j].textContent.toLowerCase();
                
                if(projectText.includes(search)) {
                    projects[j].style.border = "3px solid #E8AA00";
                    projects[j].style.boxShadow = "0 0 10px rgba(255,0,0,0.5)";
                    projects[j].style.borderRadius = "14px";
                }
            }
        }
    }
    
    // Close dropdown when clicking outside
    document.addEventListener("click", function(event) {
        const container = document.querySelector(".search-dropdown-container");
        if (container && !container.contains(event.target)) {
            const dropdown = document.getElementById("searchDropdown");
            if (dropdown && searchOpen) {
                dropdown.classList.remove("show");
                searchOpen = false;
                document.getElementById("smoothSearchInput").value = "";
                searchProjects(""); // Clear search when closing
            }
        }
    });
    
    // Close dropdown on Escape key
    document.addEventListener("keydown", function(event) {
        if (event.key === "Escape" && searchOpen) {
            const dropdown = document.getElementById("searchDropdown");
            dropdown.classList.remove("show");
            searchOpen = false;
            document.getElementById("smoothSearchInput").value = "";
            searchProjects(""); // Clear search when closing
        }
    });
    
    jQuery(document).ready(function($) {
        $("#projectSearch").on("keyup input", function() {
            var searchText = $(this).val().toLowerCase();
            
            // Remove all previous highlights
            $(".highlight-match").removeClass("highlight-match");
            
            if(searchText.length > 0) {
                // Find all project posts and check content
                $(".our-project, [class*=\"our-project\"], [class*=\"type-our-project\"], .e-loop-item").each(function() {
                    var postContent = $(this).text().toLowerCase();
                    
                    if(postContent.indexOf(searchText) !== -1) {
                        $(this).addClass("highlight-match");
                    }
                });
            }
        });
    });
    </script>';
}
add_shortcode('project_search_filter', 'project_search_filter');

// Alternative version - even more direct
function simple_search_box() {
    ob_start();
    ?>
    <div class="project-search-container">
        <input type="text" id="searchProjects" placeholder="Search" style="padding: 10px; width: 250px; border: 1px solid #ddd; border-radius: 4px;">
        🔍
    </div>
    
    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchProjects');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            // Remove previous highlights
            document.querySelectorAll('.red-highlight').forEach(el => {
                el.classList.remove('red-highlight');
                el.style.border = '';
                el.style.boxShadow = '';
                el.style.borderRadius = '';
            });
            
            if (searchTerm.length > 0) {
                // Find all potential project containers
                const allElements = document.querySelectorAll('div');
                
                allElements.forEach(element => {
                    const text = element.textContent.toLowerCase();
                    
                    // Check if it contains project-related classes and matches search
                    if ((element.className.includes('our-project') || 
                         element.className.includes('type-our-project') ||
                         element.className.includes('e-loop-item')) && 
                        text.includes(searchTerm)) {
                        
                        element.classList.add('red-highlight');
                        element.style.border = '3px solid #E8AA00';
                        element.style.borderRadius = '14px';
                        element.style.boxShadow = '0 0 10px rgba(255,0,0,0.5)';
                    }
                });
            }
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('simple_search', 'simple_search_box');

// Most basic version - inline everything with previous searchbar style
function basic_project_search() {
    return '
    <div class="search-dropdown-container" style="position: relative; display: inline-block; margin: 20px 0;">
        <div class="search-trigger" onclick="toggleBasicSearch()" style="
            display: flex;
			align-items: center;
			width : 250px;
			gap: 10px;
			padding: 15px 20px;
			border-radius: 8px;
			cursor: pointer;
			transition: all 0.3s ease;
			user-select: none;
        ">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <span style="color: #6c757d;font-size: 16px;font-family: Bierstadt;">Search</span>
        </div>
        
        <div class="search-dropdown" id="basicSearchDropdown" style="
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e9ecef;
            border-top: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        ">
            <input type="text" 
                   onkeyup="searchProjects(this.value)" 
                   placeholder="Type to search projects..." 
                   style="
                       width: 100%;
                       border: none;
                       padding: 15px 20px;
                       font-size: 16px;
                       outline: none;
                       border-radius: 0 0 8px 8px;
                       box-sizing: border-box;
                   ">
        </div>
    </div>
    
    <style>
    .search-trigger:hover {
        background: #e9ecef !important;
        border-color: #ced4da !important;
    }
    
    .search-dropdown.show {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
    }
    
    .search-dropdown input:focus {
        box-shadow: 0 0 0 3px rgba(0,123,255,0.25);
    }
    </style>
    
    <script>
    let basicSearchOpen = false;
    
    function toggleBasicSearch() {
        const dropdown = document.getElementById("basicSearchDropdown");
        const input = dropdown.querySelector("input");
        
        if (!basicSearchOpen) {
            dropdown.classList.add("show");
            basicSearchOpen = true;
            setTimeout(() => {
                input.focus();
            }, 150);
        } else {
            dropdown.classList.remove("show");
            basicSearchOpen = false;
            input.value = "";
            searchProjects(""); // Clear search when closing
        }
    }
    
    function searchProjects(searchValue) {
        var search = searchValue.toLowerCase().trim();
        
        // Always get all projects and clear highlights first
        var projects = document.querySelectorAll(".our-project, .type-our-project, .e-loop-item, [class*=\"project\"]");
        
        // Clear all highlights from all projects
        for(var i = 0; i < projects.length; i++) {
            projects[i].style.border = "";
            projects[i].style.boxShadow = "";
            projects[i].style.borderRadius = "";
        }
        
        // Only add highlights if search has content
        if(search.length > 0) {
            for(var j = 0; j < projects.length; j++) {
                var projectText = projects[j].textContent.toLowerCase();
                
                if(projectText.includes(search)) {
                    projects[j].style.border = "3px solid #E8AA00";
                    projects[j].style.boxShadow = "0 0 10px rgba(255,0,0,0.5)";
                    projects[j].style.borderRadius = "14px";
                }
            }
        }
    }
    
    // Close dropdown when clicking outside
    document.addEventListener("click", function(event) {
        const container = document.querySelector(".search-dropdown-container");
        if (container && !container.contains(event.target)) {
            const dropdown = document.getElementById("basicSearchDropdown");
            if (dropdown && basicSearchOpen) {
                dropdown.classList.remove("show");
                basicSearchOpen = false;
                dropdown.querySelector("input").value = "";
                searchProjects(""); // Clear search when closing
            }
        }
    });
    
    // Close dropdown on Escape key
    document.addEventListener("keydown", function(event) {
        if (event.key === "Escape" && basicSearchOpen) {
            const dropdown = document.getElementById("basicSearchDropdown");
            dropdown.classList.remove("show");
            basicSearchOpen = false;
            dropdown.querySelector("input").value = "";
            searchProjects(""); // Clear search when closing
        }
    });
    </script>';
}
add_shortcode('basic_search', 'basic_project_search');
