<?php
/**
 * Advanced Result Analytics Engine
 * Provides comprehensive analysis of student performance
 */

class ResultAnalyzer {
    private $subjects;
    private $totalMarks;
    private $totalSubjects;
    private $average;
    private $grades;
    
    public function __construct($subjects) {
        $this->subjects = $subjects;
        $this->totalSubjects = count($subjects);
        $this->calculateBasics();
        $this->calculateGrades();
    }
    
    private function calculateBasics() {
        $this->totalMarks = 0;
        foreach ($this->subjects as $subject) {
            $this->totalMarks += $subject['score'];
        }
        $this->average = $this->totalSubjects > 0 ? round($this->totalMarks / $this->totalSubjects, 2) : 0;
    }
    
    private function calculateGrades() {
        $this->grades = [];
        foreach ($this->subjects as $subject) {
            $this->grades[] = $this->getGradeInfo($subject['score']);
        }
    }
    
    public function calculateAnalytics() {
        return [
            'total_marks' => $this->totalMarks,
            'average' => $this->average,
            'total_subjects' => $this->totalSubjects,
            'highest_score' => $this->getHighestScore(),
            'lowest_score' => $this->getLowestScore(),
            'passing_subjects' => $this->getPassingSubjects(),
            'failing_subjects' => $this->getFailingSubjects(),
            'grade_point' => $this->calculateGradePoint(),
            'percentile' => $this->calculatePercentile(),
            'improvement_areas' => $this->getImprovementAreas(),
            'strengths' => $this->getStrengths()
        ];
    }
    
    public function getGradeDistribution() {
        $distribution = [
            'A+' => 0, 'A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0
        ];
        
        foreach ($this->subjects as $subject) {
            $grade = $this->getGradeInfo($subject['score'])['grade'];
            $distribution[$grade]++;
        }
        
        return $distribution;
    }
    
    public function getPerformanceLevel() {
        if ($this->average >= 90) return ['Exceptional', 'success', 'fas fa-trophy'];
        if ($this->average >= 80) return ['Excellent', 'success', 'fas fa-star'];
        if ($this->average >= 70) return ['Good', 'info', 'fas fa-thumbs-up'];
        if ($this->average >= 60) return ['Satisfactory', 'warning', 'fas fa-check'];
        if ($this->average >= 50) return ['Needs Improvement', 'warning', 'fas fa-exclamation'];
        return ['Requires Attention', 'danger', 'fas fa-exclamation-triangle'];
    }
    
    public function getRecommendations() {
        $recommendations = [];
        
        // Performance-based recommendations
        if ($this->average >= 90) {
            $recommendations[] = [
                'type' => 'excellence',
                'title' => 'Outstanding Performance',
                'message' => 'Maintain this exceptional standard and consider advanced coursework.',
                'icon' => 'fas fa-trophy'
            ];
        } elseif ($this->average >= 70) {
            $recommendations[] = [
                'type' => 'improvement',
                'title' => 'Good Progress',
                'message' => 'Focus on weak areas to achieve excellence in all subjects.',
                'icon' => 'fas fa-chart-line'
            ];
        } else {
            $recommendations[] = [
                'type' => 'attention',
                'title' => 'Needs Attention',
                'message' => 'Consider additional study time and seek help from teachers.',
                'icon' => 'fas fa-exclamation-triangle'
            ];
        }
        
        // Subject-specific recommendations
        $weakSubjects = $this->getImprovementAreas();
        if (!empty($weakSubjects)) {
            $recommendations[] = [
                'type' => 'subjects',
                'title' => 'Focus Areas',
                'message' => 'Pay special attention to: ' . implode(', ', array_slice($weakSubjects, 0, 3)),
                'icon' => 'fas fa-book'
            ];
        }
        
        // Study pattern recommendations
        $consistency = $this->calculateConsistency();
        if ($consistency < 0.7) {
            $recommendations[] = [
                'type' => 'consistency',
                'title' => 'Improve Consistency',
                'message' => 'Work on maintaining consistent performance across all subjects.',
                'icon' => 'fas fa-balance-scale'
            ];
        }
        
        return $recommendations;
    }
    
    private function getGradeInfo($score) {
        if ($score >= 90) return ['grade' => 'A+', 'description' => 'Excellent', 'color' => 'success', 'points' => 4.0];
        if ($score >= 80) return ['grade' => 'A', 'description' => 'Very Good', 'color' => 'success', 'points' => 3.7];
        if ($score >= 70) return ['grade' => 'B', 'description' => 'Good', 'color' => 'info', 'points' => 3.0];
        if ($score >= 60) return ['grade' => 'C', 'description' => 'Fair', 'color' => 'warning', 'points' => 2.0];
        if ($score >= 50) return ['grade' => 'D', 'description' => 'Pass', 'color' => 'warning', 'points' => 1.0];
        return ['grade' => 'F', 'description' => 'Fail', 'color' => 'danger', 'points' => 0.0];
    }
    
    private function getHighestScore() {
        $highest = ['score' => 0, 'subject' => ''];
        foreach ($this->subjects as $subject) {
            if ($subject['score'] > $highest['score']) {
                $highest = [
                    'score' => $subject['score'],
                    'subject' => $subject['subject_name']
                ];
            }
        }
        return $highest;
    }
    
    private function getLowestScore() {
        $lowest = ['score' => 100, 'subject' => ''];
        foreach ($this->subjects as $subject) {
            if ($subject['score'] < $lowest['score']) {
                $lowest = [
                    'score' => $subject['score'],
                    'subject' => $subject['subject_name']
                ];
            }
        }
        return $lowest;
    }
    
    private function getPassingSubjects() {
        return array_filter($this->subjects, function($subject) {
            return $subject['score'] >= 50;
        });
    }
    
    private function getFailingSubjects() {
        return array_filter($this->subjects, function($subject) {
            return $subject['score'] < 50;
        });
    }
    
    private function calculateGradePoint() {
        $totalPoints = 0;
        foreach ($this->subjects as $subject) {
            $gradeInfo = $this->getGradeInfo($subject['score']);
            $totalPoints += $gradeInfo['points'];
        }
        return $this->totalSubjects > 0 ? round($totalPoints / $this->totalSubjects, 2) : 0;
    }
    
    private function calculatePercentile() {
        // Simplified percentile calculation based on average
        if ($this->average >= 95) return 99;
        if ($this->average >= 90) return 95;
        if ($this->average >= 85) return 85;
        if ($this->average >= 80) return 75;
        if ($this->average >= 75) return 65;
        if ($this->average >= 70) return 55;
        if ($this->average >= 65) return 45;
        if ($this->average >= 60) return 35;
        if ($this->average >= 55) return 25;
        if ($this->average >= 50) return 15;
        return 5;
    }
    
    private function getImprovementAreas() {
        $weakSubjects = [];
        foreach ($this->subjects as $subject) {
            if ($subject['score'] < 70) {
                $weakSubjects[] = $subject['subject_name'];
            }
        }
        return $weakSubjects;
    }
    
    private function getStrengths() {
        $strongSubjects = [];
        foreach ($this->subjects as $subject) {
            if ($subject['score'] >= 85) {
                $strongSubjects[] = $subject['subject_name'];
            }
        }
        return $strongSubjects;
    }
    
    private function calculateConsistency() {
        if ($this->totalSubjects <= 1) return 1.0;
        
        $variance = 0;
        foreach ($this->subjects as $subject) {
            $variance += pow($subject['score'] - $this->average, 2);
        }
        $variance /= $this->totalSubjects;
        $standardDeviation = sqrt($variance);
        
        // Normalize consistency (lower standard deviation = higher consistency)
        return max(0, 1 - ($standardDeviation / 50));
    }
    
    public function getSubjectAnalysis($subjectName) {
        foreach ($this->subjects as $subject) {
            if ($subject['subject_name'] === $subjectName) {
                $gradeInfo = $this->getGradeInfo($subject['score']);
                return [
                    'score' => $subject['score'],
                    'max_marks' => $subject['max_marks'],
                    'percentage' => round(($subject['score'] / $subject['max_marks']) * 100, 1),
                    'grade' => $gradeInfo['grade'],
                    'description' => $gradeInfo['description'],
                    'color' => $gradeInfo['color'],
                    'points' => $gradeInfo['points'],
                    'rank' => $this->getSubjectRank($subject['score'])
                ];
            }
        }
        return null;
    }
    
    private function getSubjectRank($score) {
        $scores = array_column($this->subjects, 'score');
        rsort($scores);
        $rank = array_search($score, $scores) + 1;
        return $rank;
    }
    
    public function generateInsights() {
        $insights = [];
        
        // Performance trend
        if ($this->average >= 85) {
            $insights[] = "Exceptional academic performance across most subjects.";
        } elseif ($this->average >= 70) {
            $insights[] = "Strong academic foundation with room for improvement.";
        } else {
            $insights[] = "Requires focused attention to improve overall performance.";
        }
        
        // Subject balance
        $consistency = $this->calculateConsistency();
        if ($consistency >= 0.8) {
            $insights[] = "Demonstrates consistent performance across all subjects.";
        } else {
            $insights[] = "Performance varies significantly between subjects.";
        }
        
        // Specific achievements
        $strengths = $this->getStrengths();
        if (!empty($strengths)) {
            $insights[] = "Shows particular strength in " . implode(', ', array_slice($strengths, 0, 2)) . ".";
        }
        
        return $insights;
    }
}
?>