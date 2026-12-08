<?php
// functions.php - only functions here (no HTML, no data, no output)

// Takes a number, returns text: 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Takes the list and a level name, returns a shorter list
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Takes the list, returns a list of "Title (Length)" text lines
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}

// Takes the list, returns the total number of weeks
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
