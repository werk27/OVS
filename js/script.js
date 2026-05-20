// Backend API integration replaces local storage mockup.


// Initial seed data is now in database.sql


/**
 * Online Voting System - Frontend Logic
 * Integrates with PHP Backend APIs
 */

class VotingSystem {
    // API Helper
    async request(url, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: { 'Content-Type': 'application/json' }
        };
        if (data) options.body = JSON.stringify(data);

        try {
            const res = await fetch(`backend/${url}`, options);
            const json = await res.json();
            return json;
        } catch (e) {
            console.error('API Error:', e);
            return { success: false, message: 'Server connection error.' };
        }
    }

    // --- Authentication ---

    async registerUser(userData) {
        const res = await this.request('auth/register.php', 'POST', userData);
        return { success: res.status === 'success', message: res.message };
    }

    async login(identifier, password) {
        const res = await this.request('auth/login.php', 'POST', { identifier, password });

        if (res.status === 'success') {
            // Save user session client-side for UI updates, though actual session is server-side
            localStorage.setItem('ovs_user', JSON.stringify(res.user));
            return { success: true, user: res.user };
        }
        return { success: false, message: res.message };
    }

    async logout() {
        await this.request('auth/logout.php', 'GET');
        localStorage.removeItem('ovs_user');
        window.location.href = 'index.html';
    }

    getUser() {
        return JSON.parse(localStorage.getItem('ovs_user'));
    }

    checkAuth(requiredRole = null) {
        const user = this.getUser();
        if (!user) {
            window.location.href = 'login.html';
            return null;
        }
        if (requiredRole && user.role !== requiredRole) {
            alert('Access Denied.');
            window.location.href = 'index.html';
            return null;
        }
        return user;
    }

    // --- Data Access & Actions ---

    async getCandidates() {
        const res = await this.request('admin/get_candidates.php', 'GET');
        return res.candidates || [];
    }

    async castVote(candidateId) {
        const res = await this.request('voter/cast_vote.php', 'POST', { candidate_id: candidateId });
        return { success: res.status === 'success', message: res.message };
    }

    async addCandidate(data) {
        const res = await this.request('admin/add_candidate.php', 'POST', data);
        return { success: res.status === 'success', message: res.message };
    }

    async deleteCandidate(id) {
        const res = await this.request('admin/delete_candidate.php', 'POST', { id });
        return { success: res.status === 'success', message: res.message };
    }
}

// Instantiate global app
const app = new VotingSystem();
