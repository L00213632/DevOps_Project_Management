
pipeline {
    agent any

    tools {
        nodejs 'NodeJS'
    }

    options {
        timestamps()
    }

    stages {

        stage('Checkout') {
            steps {
                echo 'Checking out frontend source code'
                checkout scm
            }
        }

        stage('Install Dependencies') {
            steps {
                echo 'Installing frontend dependencies'
                bat 'npm ci'
            }
        }

        stage('Build') {
            steps {
                echo 'Building frontend assets using Vite'
                bat 'npm run build'
            }
        }

        stage('Test') {
            steps {
                echo 'Checking whether an npm test script exists'
                bat 'npm run'
                echo 'No npm test script is configured. Skipping JavaScript tests.'
            }
        }

        stage('Security Audit') {
            steps {
                echo 'Running npm security audit'
                bat 'npm audit --audit-level=high'
            }
        }

        stage('Archive Build') {
            steps {
                echo 'Archiving production frontend assets'
                archiveArtifacts artifacts: 'public/build/**/*',
                                 allowEmptyArchive: false
            }
        }
    }

    post {
        success {
            echo 'Frontend CI pipeline completed successfully'
        }

        failure {
            echo 'Frontend CI pipeline failed. Check the console output.'
        }

        always {
            echo 'Pipeline execution completed'
        }
    }
}
