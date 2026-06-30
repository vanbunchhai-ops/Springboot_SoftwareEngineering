package com.kingdomofwonder.service;

import com.kingdomofwonder.entity.User;
import com.kingdomofwonder.exception.ResourceNotFoundException;
import com.kingdomofwonder.repository.UserRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class UserService {

    private final UserRepository repository;

    public UserService(UserRepository repository) {
        this.repository = repository;
    }

    public List<User> findAll() {
        return repository.findAll();
    }

    public User findById(Long id) {
        return repository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("User not found: " + id));
    }

    public User create(User user) {
        return repository.save(user);
    }

    public User update(Long id, User updated) {
        User existing = findById(id);
        existing.setName(updated.getName());
        existing.setEmail(updated.getEmail());
        existing.setPhone(updated.getPhone());
        existing.setAddress(updated.getAddress());
        existing.setRole(updated.getRole());
        existing.setIsActive(updated.getIsActive());
        if (updated.getPassword() != null && !updated.getPassword().isEmpty()) {
            existing.setPassword(updated.getPassword());
        }
        return repository.save(existing);
    }

    public void delete(Long id) {
        repository.delete(findById(id));
    }
}