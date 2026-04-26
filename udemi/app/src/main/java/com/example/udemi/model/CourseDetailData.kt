package com.example.udemi.model

data class CourseDetailData(
    val id: Int,
    val title: String,
    val teacher: String,
    val category: String,
    val duration: String,
    val progress: Float,
    val totalLessons: Int,
    val description: String,
    val lessons: List<Lesson>
)