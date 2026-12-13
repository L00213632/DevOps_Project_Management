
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
                bat 'npm ci'
            }
        }

        stage('Build') {
            steps {
                bat 'npm run build'
            }
        }

        stage('Test') {
            steps {
                bat 'npm test -- --watchAll=false'
            }
        }

        stage('Security Audit') {
            steps {
                bat 'npm audit --audit-level=high'
            }
        }

        stage('Archive Build') {
            steps {
                archiveArtifacts artifacts: 'dist/**/*',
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
