pipeline {
    agent any

    stages {

        stage('Checkout') {
            steps {
                echo 'Checking Green Leaf Nursery project...'
            }
        }

        stage('Check Files') {
            steps {
                bat 'dir'
            }
        }

        stage('Validate Project') {
            steps {
                bat 'if exist index1.php (echo Green Leaf Nursery project found) else (exit /b 1)'
            }
        }
    }

    post {
        success {
            echo 'Green Leaf Nursery Pipeline Completed Successfully!'
        }
    }
}
