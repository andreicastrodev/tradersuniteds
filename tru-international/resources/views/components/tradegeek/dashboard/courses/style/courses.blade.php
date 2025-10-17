{{-- TradeGeek Courses CSS Styles --}}
<style>
.wrapper {
    min-height: 100vh;
    width: 100%;
    background-color: #fff;
    display: flex;
    flex-direction: column;
    border-radius: 5px 5px 0px 0px;
    box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
    font-family: "Schibsted Grotesk", sans-serif;
}

.course-nav {
    padding: 1rem 2rem;
}

.course-nav-container {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.filter-dropdown {
    display: block;
}

.filter-dropdown select {
    width: 200px;
    padding: 0.75rem 1rem 0.75rem 1rem;
    padding-right: 2.5rem;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    background-color: white;
    font-size: 1rem;
    font-family: "Schibsted Grotesk", sans-serif;
    font-weight: 600;
    color: #414141;
    cursor: pointer;
    transition: all 0.3s ease;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.75rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
}

.filter-dropdown select:hover {
    border-color: #333;
}

.filter-dropdown select:focus {
    outline: none;
    border-color: #333;
    box-shadow: 0 0 0 3px rgba(51, 51, 51, 0.1);
}

.course-list {
    margin-top: 2rem;
    padding: 1rem 2rem;
}

.course-list-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1rem;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    justify-content: start;
}

.course-list-item-container {
    display: flex;
    gap: .5rem;
    justify-content: space-around;
    width: 100%;
}

.course-list-item {
    display: flex;
    flex-direction: column;
    gap: .5rem;
    align-items: center;
    width: 100%;
    max-width: 400px;
    background-color: #f4f4f4;
    border-radius: 10px;
    padding: 1rem;
    cursor: pointer;
    user-select: none;
    transition: 0.3s ease-in-out;
    min-height: 200px;
    justify-content: space-between;
}

.course-list-item:hover {
    background-color: #e0e0e0;
}

.course-list-item-img {
    width: 100px;
    height: 100px;
    flex-basis: 30%;
    object-fit: cover;
    border-radius: 8px;
}

.course-list-item-block {
    margin-left: .5rem;
    display: flex;
    flex-direction: column;
    gap: .5rem;
    align-items: center;
    flex-basis: 70%;
}

.course-list-item-title {
    font-size: 1rem;
    font-weight: 600;
    color: #414141;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
    align-self: start;
}

.course-list-item-description {
    font-size: .9rem;
    font-weight: 600;
    color: #414141;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
    align-self: start;
}

.course-progress {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: .5rem;
    margin-top: .5rem;
}

.course-progress .progress-bar-container {
    width: 100%;
    height: 8px;
    background-color: #e0e0e0;
    border-radius: 4px;
    overflow: hidden;
}

.course-progress .progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #28a745, #20c997);
    border-radius: 4px;
    transition: width 0.3s ease;
}

.course-progress .progress-text {
    font-size: 0.8rem;
    font-weight: 600;
    color: #28a745;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
    text-align: center;
}

.course-progress .progress-percentage {
    font-size: 0.9rem;
    font-weight: 700;
    color: #28a745;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.course-progress .progress-complete {
    font-size: 0.8rem;
    font-weight: 600;
    color: #6c757d;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.pagination-container {
    padding: 1rem 2rem;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 2rem;
}

.custom-pagination {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    width: 100%;
    max-width: 1200px;
}

.page-numbers {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
}

.page-number {
    padding: 0.5rem 0.75rem;
    border: 1px solid #dee2e6;
    background-color: white;
    color: #495057;
    text-decoration: none;
    border-radius: 4px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    min-width: 40px;
    text-align: center;
}

.page-number:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
}

.page-number.active {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.page-number.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}

.results-text {
    font-size: 0.9rem;
    color: #6c757d;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    .course-nav {
        padding: 0.5rem 1rem;
    }

    .course-list {
        padding: 0.5rem 1rem;
    }

    .course-list-container {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    .course-list-item-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .course-list-item {
        min-height: auto;
        padding: 0.75rem;
    }

    .course-list-item-img {
        display: none;
    }

    .course-list-item-block {
        margin-left: 0;
        align-items: center;
    }

    .course-list-item-description {
        text-align: left;
    }

    .filter-dropdown select {
        width: 100%;
        padding: 0.6rem;
        padding-right: 2.5rem;
        font-size: 0.9rem;
        background-position: right 0.6rem center;
    }

    .pagination-container {
        padding: 0.5rem 1rem;
    }

    .page-numbers {
        gap: 0.25rem;
    }

    .page-number {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .course-nav {
        padding: 0.5rem;
    }

    .filter-dropdown select {
        padding: 0.5rem;
        padding-right: 2.5rem;
        font-size: 0.9rem;
        background-position: right 0.5rem center;
    }
}
</style>
