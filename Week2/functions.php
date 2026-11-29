<?php
	function formatDuration($weeks) {
	  return (int)$weeks;
	}
	
	function getCoursesByLevel($courses, $level) {
	  return array_filter(
	    $courses,
	    fn($course) => $course["Level"] === $level
	  );
	}

	function getCourseSummaries($courses){
		return array_map(
			fn($course) => $course["title"] . " (" . $course["Length"] . ")",
			$courses
		);
	}

	function getTotalWeeks($courses){
		return array_reduce(
			$courses,
			fn($total, $course) => $total + formatDuration($course["Length"]),
			0
		);
	}
?>