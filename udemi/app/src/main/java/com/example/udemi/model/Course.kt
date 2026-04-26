package com.example.udemi.model

data class Course(
    val id: Int,
    val title: String,
    val teacher: String,
    val category: String,
    val duration: String,
    val progress: Float,
    val lessons: Int
)